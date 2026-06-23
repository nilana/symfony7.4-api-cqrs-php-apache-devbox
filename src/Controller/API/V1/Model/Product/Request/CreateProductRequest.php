<?php

namespace App\Controller\API\V1\Model\Product\Request;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'CreateProductRequest',
    required: ['name', 'price']
)]
class CreateProductRequest
{
    public function __construct(
        #[OA\Property(
            description: 'Product name',
            type: 'string',
            example: 'Apple iPhone 15'
        )]
        #[Assert\NotBlank(message: 'Name is required')]
        #[Assert\Length(
            min: 2,
            max: 255,
            minMessage: 'Name must be at least {{ limit }} characters',
            maxMessage: 'Name cannot exceed {{ limit }} characters'
        )]
        public readonly string $name,

        #[OA\Property(
            description: 'Product price',
            type: 'numeric',
            example: '999.99'
        )]
        #[Assert\NotBlank(message: 'Price is required')]
        #[Assert\Positive(message: 'Price must be a positive number')]
        #[Assert\Type(type: 'numeric', message: 'Price must be a number')]
        public readonly float $price
    ) {}
}