<?php

namespace App\Controller\API\V1\Model\Product\Response;

use App\Entity\Product;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductResponse')]
class ProductResponse
{
    public function __construct(
        #[OA\Property(example: 1)]
        public readonly int $id,

        #[OA\Property(example: 'Apple iPhone 15')]
        public readonly string $name,

        #[OA\Property(example: '999.99')]
        public readonly string $price,

        #[OA\Property(example: 1)]
        public readonly int $sellerId,

        #[OA\Property(example: '2024-01-01 00:00:00')]
        public readonly string $createdAt,

        #[OA\Property(example: '2024-01-01 00:00:00')]
        public readonly string $updatedAt
    ) {}

    public static function fromEntity(Product $product): self
    {
        return new self(
            id:        $product->getId(),
            name:      $product->getName(),
            price:     $product->getPrice(),
            sellerId:  $product->getSeller()->getId(),
            createdAt: $product->getCreatedAt()->format('Y-m-d H:i:s'),
            updatedAt: $product->getUpdatedAt()->format('Y-m-d H:i:s')
        );
    }

    public function toArray(): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'price'     => $this->price,
            'sellerId'  => $this->sellerId,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt
        ];
    }
}