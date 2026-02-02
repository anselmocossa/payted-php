<?php

declare(strict_types=1);

namespace Payted\Laravel;

use Illuminate\Support\ServiceProvider;
use Payted\PaytedClient;
use Payted\Webhook\WebhookValidator;

/**
 * Laravel service provider for Payted SDK.
 */
class PaytedServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/config/payted.php', 'payted');

        // Register PaytedClient as singleton
        $this->app->singleton(PaytedClient::class, function ($app) {
            $config = $app['config']['payted'];

            return new PaytedClient(
                $config['api_token'] ?? '',
                [
                    'base_url' => $config['base_url'] ?? 'https://pay.ted.co.mz/api',
                    'timeout' => $config['timeout'] ?? 60,
                ]
            );
        });

        // Alias for convenience
        $this->app->alias(PaytedClient::class, 'payted');

        // Register WebhookValidator
        $this->app->singleton(WebhookValidator::class, function ($app) {
            $config = $app['config']['payted'];

            return new WebhookValidator(
                $config['webhook_secret'] ?? ''
            );
        });

        $this->app->alias(WebhookValidator::class, 'payted.webhook');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/config/payted.php' => config_path('payted.php'),
            ], 'payted-config');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<string>
     */
    public function provides(): array
    {
        return [
            PaytedClient::class,
            WebhookValidator::class,
            'payted',
            'payted.webhook',
        ];
    }
}
