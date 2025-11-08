<?php

namespace Modules\Payment\Fedapay;

use Illuminate\Support\ServiceProvider;

class FedaPayServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../../../config/fedapay.php', 'fedapay'
        );
    }

    public function boot()
    {
        // Initialize FedaPay configuration
        \FedaPay\FedaPay::setApiKey(config('fedapay.api_key'));
        \FedaPay\FedaPay::setEnvironment(config('fedapay.sandbox') ? 'sandbox' : 'live');
        \FedaPay\FedaPay::setApiVersion(config('fedapay.api_version'));
    }
}