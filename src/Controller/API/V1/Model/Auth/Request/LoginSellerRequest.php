<?php

namespace App\Controller\API\V1\Model\Auth\Request;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginSellerRequest',
    required: ['email', 'password'],
    description: 'Request payload for seller login'
)]
class LoginSellerRequest
{
    public function __construct(
        #[OA\Property(
            description: 'Seller email address',
            type: 'string',
            format: 'email',
            example: 'john@example.com'
        )]
        public readonly string $email,

        #[OA\Property(
            description: 'Seller password',
            type: 'string',
            format: 'password',
            example: 'secret123'
        )]
        public readonly string $password
    ) {}
}