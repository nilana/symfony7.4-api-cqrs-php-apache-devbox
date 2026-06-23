<?php

namespace App\CommandHandler\Product;

use App\Command\Product\DeleteProductCommand;
use App\Exception\Product\ProductAccessDeniedException;
use App\Exception\Product\ProductNotFoundException;
use App\Repository\ProductRepository;

class DeleteProductHandler
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    public function __invoke(DeleteProductCommand $command): array
    {
        $product = $this->productRepository->find($command->id);

        // if (!$product) {
        //     throw new ProductNotFoundException();
        // }

        // if ($product->getSeller()->getId() !== $command->sellerId) {
        //     throw new ProductAccessDeniedException();
        // }

        $this->productRepository->delete($product);

        return ['message' => 'Product deleted successfully'];
    }
}