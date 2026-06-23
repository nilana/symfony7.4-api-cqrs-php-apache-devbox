<?php

namespace App\Controller\API\V1\Model\Product\Request;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(schema: 'UpdateProductRequest')]
class UpdateProductRequest
{
    public function __construct(
        #[OA\Property(
            description: 'Product name',
            type: 'string',
            example: 'Apple iPhone 15 Pro'
        )]
        #[Assert\Length(
            min: 2,
            max: 255,
            minMessage: 'Name must be at least {{ limit }} characters',
            maxMessage: 'Name cannot exceed {{ limit }} characters'
        )]
        public readonly ?string $name = null,

        #[OA\Property(
            description: 'Product price',
            type: 'numeric',
            example: '1099.99'
        )]
        #[Assert\Positive(message: 'Price must be a positive number')]
        #[Assert\Type(type: 'numeric', message: 'Price must be a number')]
        public readonly ?float $price = null
    ) {}
}