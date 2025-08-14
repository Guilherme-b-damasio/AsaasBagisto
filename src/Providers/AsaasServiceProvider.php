<?php

namespace Webkul\Asaas\Providers;

use Illuminate\Support\ServiceProvider;
use Webkul\Asaas\Payment\Asaas;
use Webkul\Payment\Payment\Payment;

class AsaasServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        $this->registerConfig();
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../Http/routes.php');
        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'asaas');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'asaas');
        $this->app->register(EventServiceProvider::class);
    }

    /**
     * Registrar configurações.
     */
    protected function registerConfig()
    {
        $this->mergeConfigFrom(
            dirname(__DIR__) . '/Config/paymentmethods.php',
            'payment_methods'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__) . '/Config/system.php',
            'core'
        );
    }
}
