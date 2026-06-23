<?php

namespace App\Controller\API\V1\Model\Product\Response;

use OpenApi\Attributes as OA;

#[OA\Schema(schema:'ProductListResponse')]
class ProductListResponse
{
    #[OA\Property(
        type: 'array',
        items: new OA\Items(ref: '#/components/schemas/ProductResponse')
    )]
    public readonly array $data;

    #[OA\Property(example: 10)]
    public readonly int $total;

    public function __construct(array $products)
    {
        $this->data  = $products;
        $this->total = count($products);
    }

    public function toArray(): array
    {
        return [
            'data'  => array_map(fn(ProductResponse $p) => $p->toArray(), $this->data),
            'total' => $this->total
        ];
    }
}