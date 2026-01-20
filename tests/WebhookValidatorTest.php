<?php

declare(strict_types=1);

namespace Payted\Tests;

use PHPUnit\Framework\TestCase;
use Payted\Webhook\WebhookValidator;
use Payted\Webhook\WebhookEvent;
use Payted\Exceptions\WebhookException;

class WebhookValidatorTest extends TestCase
{
    private string $secret = 'test-webhook-secret';
    private WebhookValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new WebhookValidator($this->secret);
    }

    public function testValidSignature(): void
    {
        $payload = json_encode([
            'event' => 'payment.completed',
            'timestamp' => date('c'),
            'data' => [
                'pagamento_id' => 'TED12345678',
                'referencia_externa' => 'ORDER-123',
                'status' => 'pago',
            ],
        ]);

        $signature = $this->validator->generateSignature($payload);

        $result = $this->validator->validate($payload, $signature);

        $this->assertEquals('payment.completed', $result['event']);
        $this->assertEquals('TED12345678', $result['data']['pagamento_id']);
    }

    public function testConstructEvent(): void
    {
        $payload = json_encode([
            'event' => 'payment.completed',
            'timestamp' => date('c'),
            'data' => [
                'pagamento_id' => 'TED12345678',
                'referencia_externa' => 'ORDER-123',
                'status' => 'pago',
            ],
        ]);

        $signature = $this->validator->generateSignature($payload);

        $event = $this->validator->constructEvent($payload, $signature);

        $this->assertInstanceOf(WebhookEvent::class, $event);
        $this->assertEquals('payment.completed', $event->event);
        $this->assertEquals('TED12345678', $event->getPagamentoId());
        $this->assertEquals('ORDER-123', $event->getReferenciaExterna());
        $this->assertTrue($event->isPaymentCompleted());
        $this->assertFalse($event->isPaymentFailed());
    }

    public function testInvalidSignatureFormat(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('Invalid signature header format');

        $this->validator->validate('{}', 'invalid-format');
    }

    public function testInvalidSignature(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('Invalid webhook signature');

        $payload = '{"event":"test"}';
        $timestamp = time();
        // Use a properly formatted but incorrect 64-char hex signature
        $invalidSignature = "t={$timestamp},v1=0000000000000000000000000000000000000000000000000000000000000000";

        $this->validator->validate($payload, $invalidSignature);
    }

    public function testExpiredTimestamp(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('Webhook timestamp expired');

        $payload = '{"event":"test"}';
        $oldTimestamp = time() - 400; // 400 seconds ago (> 300 tolerance)
        $signedPayload = "{$oldTimestamp}.{$payload}";
        $signature = hash_hmac('sha256', $signedPayload, $this->secret);

        $this->validator->validate($payload, "t={$oldTimestamp},v1={$signature}");
    }

    public function testInvalidJson(): void
    {
        $this->expectException(WebhookException::class);
        $this->expectExceptionMessage('Invalid JSON payload');

        $payload = 'not-valid-json';
        $signature = $this->validator->generateSignature($payload);

        $this->validator->validate($payload, $signature);
    }

    public function testPaymentFailedEvent(): void
    {
        $payload = json_encode([
            'event' => 'payment.failed',
            'timestamp' => date('c'),
            'data' => [
                'pagamento_id' => 'TED12345678',
                'referencia_externa' => 'ORDER-123',
                'status' => 'falhou',
            ],
        ]);

        $signature = $this->validator->generateSignature($payload);
        $event = $this->validator->constructEvent($payload, $signature);

        $this->assertTrue($event->isPaymentFailed());
        $this->assertFalse($event->isPaymentCompleted());
    }
}
