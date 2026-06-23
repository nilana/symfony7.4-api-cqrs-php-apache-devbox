<?php

namespace App\Command\Product;

class CreateProductCommand
{
    public function __construct(
        public readonly string $name,
        public readonly string $price,
        public readonly int    $sellerId
    ) {}
}