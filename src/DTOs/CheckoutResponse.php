<?php

declare(strict_types=1);

namespace Payted\DTOs;

/**
 * Checkout response DTO.
 */
class CheckoutResponse
{
    /**
     * @param bool $success Indica se a operação foi bem sucedida
     * @param string $checkoutUrl URL do checkout para redirecionar o cliente
     * @param string $pagamentoId ID do pagamento (formato TED...)
     * @param string $tipoTransacao Tipo de transação (C2B ou B2B)
     * @param array<string, float> $taxas Taxas por método de pagamento
     * @param float $valorTotal Valor total do pagamento
     * @param float $taxaInicial Taxa inicial calculada
     * @param float $valorTotalFinal Valor total final com taxas
     * @param float $percentagemApp Percentagem para a aplicação
     * @param float $percentagemParceiro Percentagem para o parceiro
     * @param int|null $parceiroId ID do parceiro (se C2B)
     */
    public function __construct(
        public bool $success,
        public string $checkoutUrl,
        public string $pagamentoId,
        public string $tipoTransacao,
        public array $taxas,
        public float $valorTotal,
        public float $taxaInicial,
        public float $valorTotalFinal,
        public float $percentagemApp,
        public float $percentagemParceiro,
        public ?int $parceiroId = null,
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
            checkoutUrl: $data['checkout_url'],
            pagamentoId: $data['pagamento_id'],
            tipoTransacao: $data['tipo_transacao'],
            taxas: $data['taxas'] ?? [],
            valorTotal: (float) $data['valor_total'],
            taxaInicial: (float) $data['taxa_inicial'],
            valorTotalFinal: (float) $data['valor_total_final'],
            percentagemApp: (float) $data['percentagem_app'],
            percentagemParceiro: (float) $data['percentagem_parceiro'],
            parceiroId: isset($data['parceiro_id']) ? (int) $data['parceiro_id'] : null,
        );
    }

    /**
     * Check if this is a C2B transaction.
     *
     * @return bool
     */
    public function isC2B(): bool
    {
        return $this->tipoTransacao === 'C2B';
    }

    /**
     * Check if this is a B2B transaction.
     *
     * @return bool
     */
    public function isB2B(): bool
    {
        return $this->tipoTransacao === 'B2B';
    }
}
