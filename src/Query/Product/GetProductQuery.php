<?php

namespace App\Query\Product;

class GetProductQuery
{
    public function __construct(
        public readonly int $id,
        public readonly int $sellerId
    ) {}
}