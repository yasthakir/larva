<?php

namespace Database\Seeders;

use App\Models\Gateway;
use Illuminate\Database\Seeder;

class FedaPayGatewaySeeder extends Seeder
{
    public function run()
    {
        Gateway::create([
            'name' => 'FedaPay',
            'gateway_code' => 'fedapay',
            'logo' => 'assets/global/gateway/fedapay.png',
            'supported_currencies' => json_encode(['XOF']),
            'credentials' => json_encode([
                'api_key' => '',
                'secret_key' => '',
                'sandbox' => true,
                'currency' => 'XOF'
            ]),
            'status' => 1,
        ]);
    }
}