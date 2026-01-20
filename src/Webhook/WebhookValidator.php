<?php

declare(strict_types=1);

namespace Payted\Webhook;

use Payted\Exceptions\WebhookException;

/**
 * Webhook signature validator.
 *
 * Validates incoming webhooks from Payted using HMAC-SHA256 signature.
 *
 * The signature format follows the Stripe pattern:
 * X-Payted-Signature: t={timestamp},v1={hmac_sha256}
 *
 * @example
 * ```php
 * $validator = new WebhookValidator('your-webhook-secret');
 *
 * try {
 *     $event = $validator->constructEvent(
 *         file_get_contents('php://input'),
 *         $_SERVER['HTTP_X_PAYTED_SIGNATURE']
 *     );
 *
 *     if ($event->isPaymentCompleted()) {
 *         $referenciaExterna = $event->getReferenciaExterna();
 *         // Process payment completion
 *     }
 * } catch (WebhookException $e) {
 *     http_response_code(400);
 *     exit('Invalid signature');
 * }
 * ```
 */
class WebhookValidator
{
    private string $webhookSecret;
    private int $tolerance;

    /**
     * Create a new webhook validator.
     *
     * @param string $webhookSecret Your webhook secret from Payted dashboard
     * @param int $tolerance Maximum allowed age of webhook in seconds (default 300 = 5 minutes)
     */
    public function __construct(string $webhookSecret, int $tolerance = 300)
    {
        $this->webhookSecret = $webhookSecret;
        $this->tolerance = $tolerance;
    }

    /**
     * Validate webhook signature and return parsed payload.
     *
     * @param string $payload Raw request body
     * @param string $signatureHeader Value of X-Payted-Signature header
     * @return array<string, mixed> Parsed JSON payload
     * @throws WebhookException If signature is invalid or expired
     */
    public function validate(string $payload, string $signatureHeader): array
    {
        // Parse signature header: t={timestamp},v1={signature}
        if (!preg_match('/t=(\d+),v1=([a-f0-9]+)/', $signatureHeader, $matches)) {
            throw new WebhookException('Invalid signature header format');
        }

        $timestamp = (int) $matches[1];
        $signature = $matches[2];

        // Check timestamp tolerance
        $currentTime = time();
        if (abs($currentTime - $timestamp) > $this->tolerance) {
            throw new WebhookException('Webhook timestamp expired');
        }

        // Verify HMAC signature
        $signedPayload = "{$timestamp}.{$payload}";
        $expectedSignature = hash_hmac('sha256', $signedPayload, $this->webhookSecret);

        if (!hash_equals($expectedSignature, $signature)) {
            throw new WebhookException('Invalid webhook signature');
        }

        $data = json_decode($payload, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new WebhookException('Invalid JSON payload');
        }

        return $data;
    }

    /**
     * Validate and construct a WebhookEvent object.
     *
     * @param string $payload Raw request body
     * @param string $signatureHeader Value of X-Payted-Signature header
     * @return WebhookEvent
     * @throws WebhookException If signature is invalid or expired
     */
    public function constructEvent(string $payload, string $signatureHeader): WebhookEvent
    {
        $data = $this->validate($payload, $signatureHeader);

        return new WebhookEvent(
            event: $data['event'],
            timestamp: $data['timestamp'],
            data: $data['data'],
        );
    }

    /**
     * Generate a signature for testing purposes.
     *
     * @param string $payload JSON payload
     * @param int|null $timestamp Unix timestamp (defaults to current time)
     * @return string Signature header value
     */
    public function generateSignature(string $payload, ?int $timestamp = null): string
    {
        $timestamp ??= time();
        $signedPayload = "{$timestamp}.{$payload}";
        $signature = hash_hmac('sha256', $signedPayload, $this->webhookSecret);

        return "t={$timestamp},v1={$signature}";
    }
}
