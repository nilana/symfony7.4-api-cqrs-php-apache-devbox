<?php

namespace App\Command\Product;

class DeleteProductCommand
{
    public function __construct(
        public readonly int $id,
        public readonly int $sellerId
    ) {}
}