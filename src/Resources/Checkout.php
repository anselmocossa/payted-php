<?php

declare(strict_types=1);

namespace Payted\Resources;

use Payted\DTOs\CheckoutRequest;
use Payted\DTOs\CheckoutResponse;
use Payted\PaytedClient;

/**
 * Checkout resource for redirect payment flow.
 *
 * Use this for payments where the customer is redirected to a checkout page.
 *
 * @example
 * ```php
 * $checkout = $client->checkout()->create([
 *     'app_id' => 1,
 *     'valor_total' => 500.00,
 *     'referencia_externa' => 'ORDER-123',
 *     'return_url' => 'https://myapp.com/success',
 *     'cancel_url' => 'https://myapp.com/cancel',
 * ]);
 *
 * // Redirect customer to checkout
 * header('Location: ' . $checkout->checkoutUrl);
 * ```
 */
class Checkout
{
    public function __construct(
        private PaytedClient $client
    ) {}

    /**
     * Create a checkout session and get redirect URL.
     *
     * @param CheckoutRequest|array<string, mixed> $data Checkout data
     * @return CheckoutResponse
     * @throws \Payted\Exceptions\PaytedException
     */
    public function create(CheckoutRequest|array $data): CheckoutResponse
    {
        if (is_array($data)) {
            $data = CheckoutRequest::fromArray($data);
        }

        $response = $this->client->post('/api/checkout', $data->toArray());

        return CheckoutResponse::fromArray($response);
    }
}
