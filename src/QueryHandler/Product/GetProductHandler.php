<?php

namespace App\QueryHandler\Product;

use App\Controller\API\V1\Model\Product\Response\ProductResponse;
use App\Exception\Product\ProductNotFoundException;
use App\Query\Product\GetProductQuery;
use App\Repository\ProductRepository;

class GetProductHandler
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    public function __invoke(GetProductQuery $query): array
    {
        $product = $this->productRepository->find($query->id);

        if (!$product) {
            throw new ProductNotFoundException();
        }

        if ($product->getSeller()->getId() !== $query->sellerId) {
            throw new ProductNotFoundException(); // hide existence from other sellers
        }

        return ProductResponse::fromEntity($product)->toArray();
    }
}