<?php

namespace App\QueryHandler\Product;

use App\Controller\API\V1\Model\Product\Response\ProductListResponse;
use App\Controller\API\V1\Model\Product\Response\ProductResponse;
use App\Query\Product\ListProductsQuery;
use App\Repository\ProductRepository;

class ListProductsHandler
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    public function __invoke(ListProductsQuery $query): array
    {
        $products = $this->productRepository->findBySeller($query->sellerId);

        return (new ProductListResponse(
            array_map(fn($p) => ProductResponse::fromEntity($p), $products)
        ))->toArray();
    }
}