<?php

namespace App\Command\Product;

class UpdateProductCommand
{
    public function __construct(
        public readonly int     $id,
        public readonly ?string $name,
        public readonly ?string $price,
        public readonly int     $sellerId
    ) {}
}