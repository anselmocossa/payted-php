<?php

declare(strict_types=1);

namespace Payted\DTOs;

/**
 * Checkout request DTO.
 */
class CheckoutRequest
{
    /**
     * @param int $appId ID da aplicação
     * @param float $valorTotal Valor total do pagamento
     * @param string $referenciaExterna Referência externa (seu ID de pedido)
     * @param array<Item>|null $itens Lista de itens/produtos
     * @param array<string, mixed>|null $metadata Metadados adicionais
     * @param string|null $logoUrl URL do logo da aplicação
     * @param string|null $appNome Nome da aplicação
     * @param string|null $cancelUrl URL de retorno em caso de cancelamento
     * @param string|null $returnUrl URL de retorno após pagamento
     * @param string|null $parceiroEmail Email do parceiro (para C2B)
     * @param string|null $parceiroNome Nome do parceiro
     * @param string|null $parceiroTipo Tipo do parceiro
     * @param string|null $parceiroContacto Contacto do parceiro
     * @param string|null $parceiroContacto2 Contacto secundário do parceiro
     * @param float|null $percentagemApp Percentagem para a aplicação
     * @param float|null $percentagemParceiro Percentagem para o parceiro
     */
    public function __construct(
        public int $appId,
        public float $valorTotal,
        public string $referenciaExterna,
        public ?array $itens = null,
        public ?array $metadata = null,
        public ?string $logoUrl = null,
        public ?string $appNome = null,
        public ?string $cancelUrl = null,
        public ?string $returnUrl = null,
        public ?string $parceiroEmail = null,
        public ?string $parceiroNome = null,
        public ?string $parceiroTipo = null,
        public ?string $parceiroContacto = null,
        public ?string $parceiroContacto2 = null,
        public ?float $percentagemApp = null,
        public ?float $percentagemParceiro = null,
    ) {}

    /**
     * Create from array.
     *
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $itens = null;
        if (isset($data['itens']) && is_array($data['itens'])) {
            $itens = array_map(
                fn($item) => $item instanceof Item ? $item : Item::fromArray($item),
                $data['itens']
            );
        }

        return new self(
            appId: (int) ($data['app_id'] ?? $data['appId']),
            valorTotal: (float) ($data['valor_total'] ?? $data['valorTotal']),
            referenciaExterna: $data['referencia_externa'] ?? $data['referenciaExterna'],
            itens: $itens,
            metadata: $data['metadata'] ?? null,
            logoUrl: $data['logo_url'] ?? $data['logoUrl'] ?? null,
            appNome: $data['app_nome'] ?? $data['appNome'] ?? null,
            cancelUrl: $data['cancel_url'] ?? $data['cancelUrl'] ?? null,
            returnUrl: $data['return_url'] ?? $data['returnUrl'] ?? null,
            parceiroEmail: $data['parceiro_email'] ?? $data['parceiroEmail'] ?? null,
            parceiroNome: $data['parceiro_nome'] ?? $data['parceiroNome'] ?? null,
            parceiroTipo: $data['parceiro_tipo'] ?? $data['parceiroTipo'] ?? null,
            parceiroContacto: $data['parceiro_contacto'] ?? $data['parceiroContacto'] ?? null,
            parceiroContacto2: $data['parceiro_contacto_2'] ?? $data['parceiroContacto2'] ?? null,
            percentagemApp: isset($data['percentagem_app']) || isset($data['percentagemApp'])
                ? (float) ($data['percentagem_app'] ?? $data['percentagemApp'])
                : null,
            percentagemParceiro: isset($data['percentagem_parceiro']) || isset($data['percentagemParceiro'])
                ? (float) ($data['percentagem_parceiro'] ?? $data['percentagemParceiro'])
                : null,
        );
    }

    /**
     * Convert to array for API request.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'app_id' => $this->appId,
            'valor_total' => $this->valorTotal,
            'referencia_externa' => $this->referenciaExterna,
        ];

        if ($this->itens !== null) {
            $data['itens'] = array_map(fn(Item $item) => $item->toArray(), $this->itens);
        }

        $optionalFields = [
            'metadata' => $this->metadata,
            'logo_url' => $this->logoUrl,
            'app_nome' => $this->appNome,
            'cancel_url' => $this->cancelUrl,
            'return_url' => $this->returnUrl,
            'parceiro_email' => $this->parceiroEmail,
            'parceiro_nome' => $this->parceiroNome,
            'parceiro_tipo' => $this->parceiroTipo,
            'parceiro_contacto' => $this->parceiroContacto,
            'parceiro_contacto_2' => $this->parceiroContacto2,
            'percentagem_app' => $this->percentagemApp,
            'percentagem_parceiro' => $this->percentagemParceiro,
        ];

        foreach ($optionalFields as $key => $value) {
            if ($value !== null) {
                $data[$key] = $value;
            }
        }

        return $data;
    }
}
