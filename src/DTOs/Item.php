<?php

declare(strict_types=1);

namespace Payted\DTOs;

/**
 * Payment item/product DTO.
 */
class Item
{
    public function __construct(
        public string $nome,
        public int $quantidade,
        public float $precoUnitario,
        public ?string $descricao = null,
        public ?string $imagemUrl = null,
    ) {}

    /**
     * Create from array.
     *
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            nome: $data['nome'],
            quantidade: (int) $data['quantidade'],
            precoUnitario: (float) ($data['preco_unitario'] ?? $data['precoUnitario']),
            descricao: $data['descricao'] ?? null,
            imagemUrl: $data['imagem_url'] ?? $data['imagemUrl'] ?? null,
        );
    }

    /**
     * Convert to array for API request.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'nome' => $this->nome,
            'quantidade' => $this->quantidade,
            'preco_unitario' => $this->precoUnitario,
            'descricao' => $this->descricao,
            'imagem_url' => $this->imagemUrl,
        ], fn($v) => $v !== null);
    }
}
