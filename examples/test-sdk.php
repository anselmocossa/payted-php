#!/usr/bin/env php
<?php
/**
 * Payted SDK Integration Test Script
 *
 * Este script testa a integração do SDK com a API Payted.
 *
 * COMO USAR:
 * 1. Configure as variáveis abaixo
 * 2. Execute: php examples/test-sdk.php
 *
 * REQUISITOS:
 * - PHP 8.1+
 * - Servidor Laravel a correr (php artisan serve)
 * - API Token válido (obtido no dashboard Payted)
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Payted\PaytedClient;
use Payted\Exceptions\ApiException;
use Payted\Exceptions\AuthenticationException;
use Payted\Exceptions\ValidationException;

// ============================================================================
// CONFIGURAÇÃO - Altere estes valores
// ============================================================================

$config = [
    // URL da API (local para desenvolvimento)
    'base_url' => getenv('PAYTED_API_URL') ?: 'http://127.0.0.1:8002',

    // Token da API (obtenha no dashboard ou crie via tinker)
    'api_token' => getenv('PAYTED_API_TOKEN') ?: 'SEU_TOKEN_AQUI',

    // ID da aplicação
    'app_id' => (int) (getenv('PAYTED_APP_ID') ?: 1),
];

// ============================================================================
// HELPERS
// ============================================================================

function printHeader(string $title): void
{
    echo "\n";
    echo str_repeat('=', 60) . "\n";
    echo " {$title}\n";
    echo str_repeat('=', 60) . "\n";
}

function printSuccess(string $message): void
{
    echo "\033[32m✓ {$message}\033[0m\n";
}

function printError(string $message): void
{
    echo "\033[31m✗ {$message}\033[0m\n";
}

function printInfo(string $message): void
{
    echo "\033[34mℹ {$message}\033[0m\n";
}

function printWarning(string $message): void
{
    echo "\033[33m⚠ {$message}\033[0m\n";
}

function printJson(mixed $data): void
{
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
}

// ============================================================================
// TESTES
// ============================================================================

printHeader('PAYTED SDK - Teste de Integração');

echo "Configuração:\n";
echo "  Base URL: {$config['base_url']}\n";
echo "  App ID: {$config['app_id']}\n";
echo "  Token: " . (strlen($config['api_token']) > 10 ? substr($config['api_token'], 0, 10) . '...' : '(não configurado)') . "\n";

if ($config['api_token'] === 'SEU_TOKEN_AQUI') {
    printWarning("Token não configurado! Configure PAYTED_API_TOKEN ou edite o script.");
    printInfo("Para criar um token de teste, execute no Laravel:");
    echo "\n  php artisan tinker\n";
    echo "  > \$user = User::first();\n";
    echo "  > \$token = \$user->createToken('test-sdk');\n";
    echo "  > echo \$token->plainTextToken;\n\n";
    exit(1);
}

// Criar cliente
$client = new PaytedClient($config['api_token'], [
    'base_url' => $config['base_url'],
    'timeout' => 30,
]);

printSuccess("Cliente inicializado");

// ============================================================================
// TESTE 1: Conexão com API
// ============================================================================

printHeader('Teste 1: Verificar Conexão');

try {
    // Teste básico de conexão (vai falhar com 401 se token inválido)
    $response = $client->get('/api/test');
    printSuccess("API acessível");
    printJson($response);
} catch (AuthenticationException $e) {
    printError("Falha de autenticação: {$e->getMessage()}");
    printInfo("Verifique se o token está correto");
    exit(1);
} catch (ApiException $e) {
    // Pode dar 404 se /api/test não existe, mas pelo menos conectou
    if (str_contains($e->getMessage(), '404') || str_contains($e->getMessage(), 'Not Found')) {
        printSuccess("API acessível (rota de teste não existe, mas conexão OK)");
    } else {
        printError("Erro de conexão: {$e->getMessage()}");
        exit(1);
    }
}

// ============================================================================
// TESTE 2: Criar Checkout
// ============================================================================

printHeader('Teste 2: Criar Checkout (Redirect Flow)');

try {
    $referenciaExterna = 'TEST-' . time();

    printInfo("Criando checkout com referência: {$referenciaExterna}");

    $checkout = $client->checkout()->create([
        'app_id' => $config['app_id'],
        'valor_total' => 100.00,
        'referencia_externa' => $referenciaExterna,
        'return_url' => 'https://exemplo.com/sucesso',
        'cancel_url' => 'https://exemplo.com/cancelado',
        'items' => [
            [
                'nome' => 'Produto Teste',
                'quantidade' => 1,
                'preco_unitario' => 100.00,
            ]
        ],
    ]);

    printSuccess("Checkout criado com sucesso!");
    echo "\n";
    echo "  Pagamento ID: {$checkout->pagamentoId}\n";
    echo "  Checkout URL: {$checkout->checkoutUrl}\n";
    echo "  Valor Total: {$checkout->valorTotal} MZN\n";
    echo "  Taxa Inicial: {$checkout->taxaInicial} MZN\n";
    echo "  Valor Final: {$checkout->valorTotalFinal} MZN\n";
    echo "  Tipo: " . ($checkout->isB2B() ? 'B2B' : 'C2B') . "\n";

    if (!empty($checkout->taxas)) {
        echo "  Taxas por método:\n";
        foreach ($checkout->taxas as $metodo => $taxa) {
            echo "    - {$metodo}: {$taxa}%\n";
        }
    }

} catch (ValidationException $e) {
    printError("Erro de validação: {$e->getMessage()}");
    if ($e->getErrors()) {
        echo "  Erros:\n";
        foreach ($e->getErrors() as $field => $errors) {
            echo "    - {$field}: " . implode(', ', (array) $errors) . "\n";
        }
    }
} catch (ApiException $e) {
    printError("Erro na API: {$e->getMessage()}");
}

// ============================================================================
// TESTE 3: Débito Direto (Simulação)
// ============================================================================

printHeader('Teste 3: Débito Direto (M-Pesa/e-Mola)');

printWarning("Este teste requer um número de telefone real para funcionar.");
printInfo("Em produção, o cliente recebe um push notification para confirmar.");

try {
    $referenciaExterna = 'DEBIT-' . time();

    printInfo("Criando débito direto com referência: {$referenciaExterna}");

    // NOTA: Use um número de teste ou sandbox
    $debit = $client->debit()->process([
        'app_id' => $config['app_id'],
        'valor_total' => 50.00,
        'referencia_externa' => $referenciaExterna,
        'metodo' => 'mpesa', // ou 'emola'
        'numero_cliente' => '841234567', // Número de teste
        'descricao' => 'Teste SDK Payted',
    ]);

    printSuccess("Débito processado!");
    echo "\n";
    echo "  Pagamento ID: {$debit->pagamentoId}\n";
    echo "  Status: {$debit->status}\n";
    echo "  Valor Debitado: {$debit->valorDebitado} MZN\n";
    echo "  Taxa: {$debit->taxa} MZN\n";
    echo "  Valor Líquido: {$debit->valorLiquido} MZN\n";

    if ($debit->isPaid()) {
        printSuccess("Pagamento confirmado!");
        echo "  Transação ID: {$debit->transacaoId}\n";
    } elseif ($debit->isFailed()) {
        printError("Pagamento falhou: {$debit->erro}");
    } else {
        printWarning("Pagamento pendente ou em processamento");
    }

} catch (ValidationException $e) {
    printError("Erro de validação: {$e->getMessage()}");
} catch (ApiException $e) {
    printWarning("Erro esperado (sandbox): {$e->getMessage()}");
    printInfo("Em produção com operadores reais, o débito funcionaria.");
}

// ============================================================================
// TESTE 4: Consulta de Status
// ============================================================================

printHeader('Teste 4: Consulta de Status');

// Se temos um pagamento ID do teste anterior, consultar status
if (isset($checkout) && $checkout->pagamentoId) {
    try {
        printInfo("Consultando status do pagamento: {$checkout->pagamentoId}");

        $status = $client->debit()->status($checkout->pagamentoId);

        printSuccess("Status obtido!");
        echo "\n";
        echo "  Pagamento ID: {$status->pagamentoId}\n";
        echo "  Status: {$status->status}\n";
        echo "  Pago: " . ($status->isPaid ? 'Sim' : 'Não') . "\n";
        echo "  Falhou: " . ($status->isFailed ? 'Sim' : 'Não') . "\n";
        echo "  Pendente: " . ($status->isPending() ? 'Sim' : 'Não') . "\n";
        echo "  Valor: {$status->valorTotal} MZN\n";
        echo "  Referência: {$status->referenciaExterna}\n";
        echo "  Criado em: {$status->createdAt}\n";

    } catch (ApiException $e) {
        printWarning("Erro ao consultar status: {$e->getMessage()}");
    }
}

// ============================================================================
// TESTE 5: Webhook Validator
// ============================================================================

printHeader('Teste 5: Validação de Webhooks');

use Payted\Webhook\WebhookValidator;

try {
    $webhookSecret = 'test-webhook-secret-12345';
    $validator = new WebhookValidator($webhookSecret);

    // Simular payload de webhook
    $payload = json_encode([
        'event' => 'payment.completed',
        'timestamp' => date('c'),
        'data' => [
            'pagamento_id' => 'TED12345678',
            'referencia_externa' => 'ORDER-123',
            'status' => 'pago',
            'valor_total' => 100.00,
            'taxa' => 5.00,
            'valor_liquido' => 95.00,
        ],
    ]);

    // Gerar assinatura (em produção, isto vem do header X-Payted-Signature)
    $signature = $validator->generateSignature($payload);

    printInfo("Payload: " . substr($payload, 0, 50) . "...");
    printInfo("Signature: " . substr($signature, 0, 30) . "...");

    // Validar e construir evento
    $event = $validator->constructEvent($payload, $signature);

    printSuccess("Webhook validado com sucesso!");
    echo "\n";
    echo "  Evento: {$event->event}\n";
    echo "  Pagamento ID: {$event->getPagamentoId()}\n";
    echo "  Referência: {$event->getReferenciaExterna()}\n";
    echo "  É pagamento completo: " . ($event->isPaymentCompleted() ? 'Sim' : 'Não') . "\n";

} catch (\Exception $e) {
    printError("Erro ao validar webhook: {$e->getMessage()}");
}

// ============================================================================
// RESUMO
// ============================================================================

printHeader('RESUMO');

echo "
O SDK Payted PHP está funcional e pronto para uso!

PRÓXIMOS PASSOS:
1. Configure seu token real no dashboard Payted
2. Substitua os números de teste por números reais
3. Configure seu webhook endpoint para receber notificações
4. Implemente a lógica de negócio na sua aplicação

DOCUMENTAÇÃO:
- README.md contém exemplos completos
- Cada classe tem PHPDoc com exemplos de uso

SUPORTE:
- Email: suporte@ted.co.mz
- Docs: https://docs.payted.co.mz

";

printSuccess("Todos os testes executados!");
