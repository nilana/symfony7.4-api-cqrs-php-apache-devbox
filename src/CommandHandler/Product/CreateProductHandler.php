<?php

namespace App\CommandHandler\Product;

use App\Command\Product\CreateProductCommand;
use App\Controller\API\V1\Model\Product\Response\ProductResponse;
use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Repository\SellerRepository;

class CreateProductHandler
{
    public function __construct(
        private ProductRepository $productRepository,
        private SellerRepository  $sellerRepository
    ) {}

    public function __invoke(CreateProductCommand $command): array
    {
        $seller = $this->sellerRepository->find($command->sellerId);

        $product = new Product();
        $product->setName($command->name);
        $product->setPrice($command->price);
        $product->setSeller($seller);

        $this->productRepository->save($product);

        return ProductResponse::fromEntity($product)->toArray();
    }
}