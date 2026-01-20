<?php

declare(strict_types=1);

namespace Payted\DTOs;

/**
 * Payment status response DTO.
 */
class PaymentStatus
{
    /**
     * @param bool $success Indica se a consulta foi bem sucedida
     * @param string $pagamentoId ID do pagamento
     * @param string $status Status do pagamento (pago, pendente, falhou)
     * @param bool $isPaid Indica se o pagamento foi confirmado
     * @param bool $isFailed Indica se o pagamento falhou
     * @param float $valorTotal Valor total do pagamento
     * @param float $taxa Taxa cobrada
     * @param float $valorLiquido Valor líquido (após taxas)
     * @param string $referenciaExterna Referência externa
     * @param string $transacaoId ID da transação no gateway
     * @param string $createdAt Data de criação
     * @param string $updatedAt Data de atualização
     */
    public function __construct(
        public bool $success,
        public string $pagamentoId,
        public string $status,
        public bool $isPaid,
        public bool $isFailed,
        public float $valorTotal,
        public float $taxa,
        public float $valorLiquido,
        public string $referenciaExterna,
        public string $transacaoId,
        public string $createdAt,
        public string $updatedAt,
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
            isPaid: (bool) $data['is_paid'],
            isFailed: (bool) $data['is_failed'],
            valorTotal: (float) $data['valor_total'],
            taxa: (float) $data['taxa'],
            valorLiquido: (float) $data['valor_liquido'],
            referenciaExterna: $data['referencia_externa'],
            transacaoId: $data['transacao_id'] ?? '',
            createdAt: $data['created_at'],
            updatedAt: $data['updated_at'],
        );
    }

    /**
     * Check if payment is pending.
     *
     * @return bool
     */
    public function isPending(): bool
    {
        return $this->status === 'pendente';
    }
}
