<?php

declare(strict_types=1);

namespace Payted\Webhook;

/**
 * Webhook event DTO.
 */
class WebhookEvent
{
    /**
     * @param string $event Event type (e.g., payment.completed, payment.failed)
     * @param string $timestamp Event timestamp
     * @param array<string, mixed> $data Event data
     */
    public function __construct(
        public string $event,
        public string $timestamp,
        public array $data,
    ) {}

    /**
     * Get the payment ID from the event data.
     *
     * @return string|null
     */
    public function getPagamentoId(): ?string
    {
        return $this->data['pagamento_id'] ?? null;
    }

    /**
     * Get the external reference from the event data.
     *
     * @return string|null
     */
    public function getReferenciaExterna(): ?string
    {
        return $this->data['referencia_externa'] ?? null;
    }

    /**
     * Get the payment status from the event data.
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->data['status'] ?? null;
    }

    /**
     * Check if this is a payment completed event.
     *
     * @return bool
     */
    public function isPaymentCompleted(): bool
    {
        return $this->event === 'payment.completed';
    }

    /**
     * Check if this is a payment failed event.
     *
     * @return bool
     */
    public function isPaymentFailed(): bool
    {
        return $this->event === 'payment.failed';
    }
}
