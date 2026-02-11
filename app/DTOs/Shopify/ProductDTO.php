<?php

declare(strict_types=1);

namespace App\DTOs\Shopify;

final readonly class ProductDTO
{
    /**
     * @param  VariantDTO[]  $variants
     */
    public function __construct(
        public ?int $id,
        public string $title,
        public string $handle,
        public ?string $bodyHtml,
        public string $vendor,
        public string $productType,
        public string $status,
        public array $variants = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $variants = [];

        if (isset($data['variants']) && is_array($data['variants'])) {
            $variants = array_map(
                fn (array $variant) => VariantDTO::fromArray($variant),
                $data['variants']
            );
        }

        return new self(
            id: $data['id'] ?? null,
            title: $data['title'] ?? '',
            handle: $data['handle'] ?? '',
            bodyHtml: $data['body_html'] ?? null,
            vendor: $data['vendor'] ?? '',
            productType: $data['product_type'] ?? '',
            status: $data['status'] ?? 'draft',
            variants: $variants,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'title' => $this->title,
            'handle' => $this->handle,
            'body_html' => $this->bodyHtml,
            'vendor' => $this->vendor,
            'product_type' => $this->productType,
            'status' => $this->status,
            'variants' => array_map(fn (VariantDTO $v) => $v->toArray(), $this->variants),
        ];

        if ($this->id !== null) {
            $data['id'] = $this->id;
        }

        return $data;
    }
}
