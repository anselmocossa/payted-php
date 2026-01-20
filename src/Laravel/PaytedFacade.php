<?php

declare(strict_types=1);

namespace Payted\Laravel;

use Illuminate\Support\Facades\Facade;
use Payted\PaytedClient;
use Payted\Resources\Checkout;
use Payted\Resources\Debit;

/**
 * Laravel facade for Payted SDK.
 *
 * @method static Checkout checkout()
 * @method static Debit debit()
 * @method static string getBaseUrl()
 *
 * @see PaytedClient
 */
class PaytedFacade extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return PaytedClient::class;
    }
}
