<?php

namespace Payment\Instamojo;

use Exception;
use GuzzleHttp\Client;
use Payment\Transaction\BaseTxn;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt as Crypt;

class InstamojoTxn extends BaseTxn
{
   private $api_url;


    /**
     * @var mixed|string
     */
    public function __construct($txnInfo)
    {
        parent::__construct($txnInfo);

        $gatewayInfo = gateway_info('moneyfusions');
        $this->api_url = $gatewayInfo->api_url;
    }

    public function deposit()
    {

        try {
            
            Cache::put('txn_moenyfusion', $this->txn, now()->addMinutes(10));
            Session::put('deposit_tnx', $this->txn);

            $paymentData = [
                "totalPrice" => (float) $this->amount,
                "article" => [
                    [
                        "sac" => 100,
                        "chaussure" => 100,
                    ]
                ],
                "personal_Info" => [
                    [
                        "userId" => $this->userId,
                        "orderId" =>  $this->txn,
                    ]
                ],
                "numeroSend"   => "01010101",
                "nomclient"    => $this->userName,
                "return_url"   => route('status.success', ['reftrn' => Crypt::encryptString($this->txn)]),
                "webhook_url"  => route('ipn.moneyfusion'),
            ];


            $ch = curl_init($this->api_url);

            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($paymentData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Content-Type: application/json"
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);

            curl_close($ch);

            if (curl_errno($ch)) {
                notify()->error('Something went wrong, Please check api', 'api error');
                return redirect()->back();
            } else {

                $data = json_decode($response, true);
                if (!$data || !isset($data['url'])) {
                    notify()->error('Something went wrong, Please check api', 'api error');
                    return redirect()->back();
                } else {
                     return redirect($data['url']);
                }
            }

        } catch (Exception $e) {
            notify()->error('Something went wrong, Please check api', 'api error');

            return redirect()->back();
        }

    }
}
