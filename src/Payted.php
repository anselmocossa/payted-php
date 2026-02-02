<?php

declare(strict_types=1);

namespace Payted;

/**
 * Payted SDK Factory
 *
 * Main entry point for creating Payted client instances.
 *
 * @example
 * ```php
 * use Payted\Payted;
 *
 * $client = Payted::client('your-api-token');
 *
 * // Create checkout
 * $checkout = $client->checkout()->create([
 *     'app_id' => 1,
 *     'valor_total' => 500.00,
 *     'referencia_externa' => 'ORDER-123',
 * ]);
 * ```
 */
class Payted
{
    public const VERSION = '1.0.0';

    /**
     * Create a new Payted client instance.
     *
     * @param string $apiToken Your Payted API token (Bearer token)
     * @param array<string, mixed> $options Configuration options
     *   - base_url: API base URL (default: https://pay.ted.co.mz/api)
     *   - timeout: Request timeout in seconds (default: 30)
     * @return PaytedClient
     */
    public static function client(string $apiToken, array $options = []): PaytedClient
    {
        return new PaytedClient($apiToken, $options);
    }
}
