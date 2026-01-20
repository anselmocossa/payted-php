<?php

declare(strict_types=1);

namespace Payted\Resources;

use Payted\DTOs\DebitRequest;
use Payted\DTOs\DebitResponse;
use Payted\DTOs\PaymentStatus;
use Payted\PaytedClient;

/**
 * Direct debit resource for synchronous payments.
 *
 * Use this for payments without UI redirect (e.g., POS, subscriptions).
 * The customer will receive a push notification on their phone to confirm.
 *
 * @example
 * ```php
 * $debit = $client->debit()->process([
 *     'app_id' => 1,
 *     'valor_total' => 100.00,
 *     'referencia_externa' => 'POS-456',
 *     'metodo' => 'mpesa',
 *     'numero_cliente' => '841234567',
 * ]);
 *
 * if ($debit->isPaid()) {
 *     echo "Payment successful: " . $debit->transacaoId;
 * }
 * ```
 */
class Debit
{
    public function __construct(
        private PaytedClient $client
    ) {}

    /**
     * Process a direct debit payment (synchronous).
     *
     * The request will wait for the customer to confirm on their phone.
     *
     * @param DebitRequest|array<string, mixed> $data Debit data
     * @return DebitResponse
     * @throws \Payted\Exceptions\PaytedException
     */
    public function process(DebitRequest|array $data): DebitResponse
    {
        if (is_array($data)) {
            $data = DebitRequest::fromArray($data);
        }

        $response = $this->client->post('/api/debit', $data->toArray());

        return DebitResponse::fromArray($response);
    }

    /**
     * Get payment status by payment ID.
     *
     * @param string $pagamentoId Payment ID (e.g., TED12345678)
     * @return PaymentStatus
     * @throws \Payted\Exceptions\PaytedException
     */
    public function status(string $pagamentoId): PaymentStatus
    {
        $response = $this->client->get("/api/debit/status/{$pagamentoId}");

        return PaymentStatus::fromArray($response);
    }

    /**
     * Get payment status by external reference.
     *
     * Useful when the original request timed out and you don't have the payment ID.
     *
     * @param string $referenciaExterna Your external reference (e.g., ORDER-123)
     * @return PaymentStatus
     * @throws \Payted\Exceptions\PaytedException
     */
    public function statusByReference(string $referenciaExterna): PaymentStatus
    {
        $encoded = urlencode($referenciaExterna);
        $response = $this->client->get("/api/debit/status-by-reference/{$encoded}");

        return PaymentStatus::fromArray($response);
    }
}
