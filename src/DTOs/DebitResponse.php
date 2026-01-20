<?php

declare(strict_types=1);

namespace Payted\DTOs;

/**
 * Direct debit response DTO.
 */
class DebitResponse
{
    /**
     * @param bool $success Indica se a operação foi bem sucedida
     * @param string $pagamentoId ID do pagamento
     * @param string $status Status do pagamento (pago, erro)
     * @param float $valorDebitado Valor debitado
     * @param float $taxa Taxa cobrada
     * @param float $valorLiquido Valor líquido (após taxas)
     * @param string|null $transacaoId ID da transação no gateway
     * @param string|null $mensagem Mensagem de sucesso
     * @param string|null $erro Mensagem de erro
     * @param string|null $codigoErro Código do erro
     */
    public function __construct(
        public bool $success,
        public string $pagamentoId,
        public string $status,
        public float $valorDebitado,
        public float $taxa,
        public float $valorLiquido,
        public ?string $transacaoId = null,
        public ?string $mensagem = null,
        public ?string $erro = null,
        public ?string $codigoErro = null,
    ) {}

    /**
     * Create from API response.
     *
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            success: (bool) $data['success'],
            pagamentoId: $data['pagamento_id'],
            status: $data['status'],
            valorDebitado: (float) ($data['valor_debitado'] ?? 0),
            taxa: (float) ($data['taxa'] ?? 0),
            valorLiquido: (float) ($data['valor_liquido'] ?? 0),
            transacaoId: $data['transacao_id'] ?? null,
            mensagem: $data['mensagem'] ?? null,
            erro: $data['erro'] ?? null,
            codigoErro: $data['codigo_erro'] ?? null,
        );
    }

    /**
     * Check if payment was successful.
     *
     * @return bool
     */
    public function isPaid(): bool
    {
        return $this->status === 'pago';
    }

    /**
     * Check if payment failed.
     *
     * @return bool
     */
    public function isFailed(): bool
    {
        return $this->status === 'erro';
    }
}
