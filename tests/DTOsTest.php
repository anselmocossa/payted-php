<?php

declare(strict_types=1);

namespace Payted\Tests;

use PHPUnit\Framework\TestCase;
use Payted\DTOs\Item;
use Payted\DTOs\CheckoutRequest;
use Payted\DTOs\CheckoutResponse;
use Payted\DTOs\DebitRequest;
use Payted\DTOs\DebitResponse;
use Payted\DTOs\PaymentStatus;

class DTOsTest extends TestCase
{
    public function testItemFromArray(): void
    {
        $item = Item::fromArray([
            'nome' => 'Produto Teste',
            'quantidade' => 2,
            'preco_unitario' => 100.50,
            'descricao' => 'Descrição do produto',
        ]);

        $this->assertEquals('Produto Teste', $item->nome);
        $this->assertEquals(2, $item->quantidade);
        $this->assertEquals(100.50, $item->precoUnitario);
        $this->assertEquals('Descrição do produto', $item->descricao);
    }

    public function testItemToArray(): void
    {
        $item = new Item(
            nome: 'Produto Teste',
            quantidade: 2,
            precoUnitario: 100.50,
        );

        $array = $item->toArray();

        $this->assertEquals('Produto Teste', $array['nome']);
        $this->assertEquals(2, $array['quantidade']);
        $this->assertEquals(100.50, $array['preco_unitario']);
        $this->assertArrayNotHasKey('descricao', $array);
    }

    public function testCheckoutRequestFromArray(): void
    {
        $request = CheckoutRequest::fromArray([
            'app_id' => 1,
            'valor_total' => 500.00,
            'referencia_externa' => 'ORDER-123',
            'return_url' => 'https://example.com/success',
        ]);

        $this->assertEquals(1, $request->appId);
        $this->assertEquals(500.00, $request->valorTotal);
        $this->assertEquals('ORDER-123', $request->referenciaExterna);
        $this->assertEquals('https://example.com/success', $request->returnUrl);
    }

    public function testCheckoutRequestToArray(): void
    {
        $request = new CheckoutRequest(
            appId: 1,
            valorTotal: 500.00,
            referenciaExterna: 'ORDER-123',
            returnUrl: 'https://example.com/success',
            percentagemApp: 10.0,
            percentagemParceiro: 90.0,
        );

        $array = $request->toArray();

        $this->assertEquals(1, $array['app_id']);
        $this->assertEquals(500.00, $array['valor_total']);
        $this->assertEquals('ORDER-123', $array['referencia_externa']);
        $this->assertEquals('https://example.com/success', $array['return_url']);
        $this->assertEquals(10.0, $array['percentagem_app']);
        $this->assertEquals(90.0, $array['percentagem_parceiro']);
    }

    public function testCheckoutResponseFromArray(): void
    {
        $response = CheckoutResponse::fromArray([
            'success' => true,
            'checkout_url' => 'https://payted.co.mz/checkout/TED123',
            'pagamento_id' => 'TED123',
            'tipo_transacao' => 'B2B',
            'taxas' => ['mpesa' => 5.0, 'emola' => 4.0],
            'valor_total' => 500.00,
            'taxa_inicial' => 5.0,
            'valor_total_final' => 505.00,
            'percentagem_app' => 100.0,
            'percentagem_parceiro' => 0.0,
        ]);

        $this->assertTrue($response->success);
        $this->assertEquals('TED123', $response->pagamentoId);
        $this->assertTrue($response->isB2B());
        $this->assertFalse($response->isC2B());
    }

    public function testDebitRequestFromArray(): void
    {
        $request = DebitRequest::fromArray([
            'app_id' => 1,
            'valor_total' => 100.00,
            'referencia_externa' => 'POS-456',
            'metodo' => 'mpesa',
            'numero_cliente' => '841234567',
        ]);

        $this->assertEquals(1, $request->appId);
        $this->assertEquals('mpesa', $request->metodo);
        $this->assertEquals('841234567', $request->numeroCliente);
    }

    public function testDebitResponseFromArray(): void
    {
        $response = DebitResponse::fromArray([
            'success' => true,
            'pagamento_id' => 'TED456',
            'status' => 'pago',
            'valor_debitado' => 100.00,
            'taxa' => 2.00,
            'valor_liquido' => 98.00,
            'transacao_id' => 'MPESA123',
        ]);

        $this->assertTrue($response->success);
        $this->assertTrue($response->isPaid());
        $this->assertFalse($response->isFailed());
        $this->assertEquals('MPESA123', $response->transacaoId);
    }

    public function testDebitResponseFailed(): void
    {
        $response = DebitResponse::fromArray([
            'success' => false,
            'pagamento_id' => 'TED789',
            'status' => 'erro',
            'valor_debitado' => 0,
            'taxa' => 0,
            'valor_liquido' => 0,
            'erro' => 'Saldo insuficiente',
            'codigo_erro' => 'INSUFFICIENT_FUNDS',
        ]);

        $this->assertFalse($response->success);
        $this->assertFalse($response->isPaid());
        $this->assertTrue($response->isFailed());
        $this->assertEquals('Saldo insuficiente', $response->erro);
    }

    public function testPaymentStatusFromArray(): void
    {
        $status = PaymentStatus::fromArray([
            'success' => true,
            'pagamento_id' => 'TED123',
            'status' => 'pendente',
            'is_paid' => false,
            'is_failed' => false,
            'valor_total' => 100.00,
            'taxa' => 2.00,
            'valor_liquido' => 98.00,
            'referencia_externa' => 'ORDER-123',
            'transacao_id' => '',
            'created_at' => '2024-01-01 10:00:00',
            'updated_at' => '2024-01-01 10:00:00',
        ]);

        $this->assertTrue($status->isPending());
        $this->assertFalse($status->isPaid);
        $this->assertFalse($status->isFailed);
    }
}
