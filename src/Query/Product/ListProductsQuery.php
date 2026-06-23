<?php

namespace App\Query\Product;

class ListProductsQuery
{
    public function __construct(
        public readonly int $sellerId
    ) {}
}