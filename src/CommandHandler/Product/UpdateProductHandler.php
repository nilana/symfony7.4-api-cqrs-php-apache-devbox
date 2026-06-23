<?php

namespace App\CommandHandler\Product;

use App\Command\Product\UpdateProductCommand;
use App\Controller\API\V1\Model\Product\Response\ProductResponse;
use App\Exception\Product\ProductAccessDeniedException;
use App\Exception\Product\ProductNotFoundException;
use App\Repository\ProductRepository;

class UpdateProductHandler
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    public function __invoke(UpdateProductCommand $command): array
    {
        $product = $this->productRepository->find($command->id);

        // if (!$product) {
        //     throw new ProductNotFoundException();
        // }

        // if ($product->getSeller()->getId() !== $command->sellerId) {
        //     throw new ProductAccessDeniedException();
        // }

        if ($command->name)  $product->setName($command->name);
        if ($command->price) $product->setPrice($command->price);

        $this->productRepository->save($product);

        return ProductResponse::fromEntity($product)->toArray();
    }
}