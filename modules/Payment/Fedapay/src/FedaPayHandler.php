<?php

namespace Modules\Payment\Fedapay;

use App\Enums\TxnStatus;
use App\Enums\TxnType;
use App\Models\Gateway;
use App\Models\Transaction;
use App\Traits\Payment;
use Exception;
use Illuminate\Http\Request;

class FedaPayHandler
{
    use Payment;

    public function init(Transaction $transaction)
    {
        try {
            // Use the app's `gateway_code` column (consistent with the rest of the codebase)
            $gateway = Gateway::where('gateway_code', 'fedapay')->first();
            if (! $gateway) {
                throw new Exception('FedaPay gateway not configured in the database');
            }
            $credentials = json_decode($gateway->credentials);

            // Set API configuration
            \FedaPay\FedaPay::setApiKey($credentials->api_key);
            \FedaPay\FedaPay::setEnvironment($credentials->sandbox ? 'sandbox' : 'live');

            // Create transaction
            $fedaTransaction = \FedaPay\Transaction::create([
                'description' => 'Payment for transaction #' . $transaction->tnx,
                'amount' => $transaction->amount,
                'currency' => ['iso' => $credentials->currency],
                'callback_url' => route('ipn.fedapay'),
                'customer' => [
                    'firstname' => auth()->user()->firstname,
                    'lastname' => auth()->user()->lastname,
                    'email' => auth()->user()->email,
                    'phone_number' => [
                        'number' => auth()->user()->phone ?? '',
                        'country' => 'BJ'
                    ]
                ]
            ]);

            // Save FedaPay transaction ID
            $transaction->update(['meta' => ['fedapay_id' => $fedaTransaction->id]]);

            return redirect($fedaTransaction->payment_url);

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function verify(Request $request)
    {
        try {
            // Use the app's `gateway_code` column (consistent with the rest of the codebase)
            $gateway = Gateway::where('gateway_code', 'fedapay')->first();
            if (! $gateway) {
                throw new Exception('FedaPay gateway not configured in the database');
            }
            $credentials = json_decode($gateway->credentials);

            // Set API configuration
            \FedaPay\FedaPay::setApiKey($credentials->api_key);
            \FedaPay\FedaPay::setEnvironment($credentials->sandbox ? 'sandbox' : 'live');

            $fedaTransaction = \FedaPay\Transaction::retrieve($request->id);

            if ($fedaTransaction->status === 'approved') {
                $transaction = Transaction::where('meta->fedapay_id', $fedaTransaction->id)->first();

                if ($transaction) {
                    // Update transaction status
                    $this->updateTxn(
                        $transaction,
                        TxnStatus::Success,
                        $fedaTransaction->id
                    );

                    notify()->success('Payment completed successfully');
                    return redirect()->route('user.dashboard');
                }
            }

            notify()->error('Payment failed');
            return redirect()->route('user.dashboard');

        } catch (Exception $e) {
            notify()->error($e->getMessage());
            return redirect()->route('user.dashboard');
        }
    }
}