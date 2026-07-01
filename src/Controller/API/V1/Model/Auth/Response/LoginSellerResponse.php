<?php

namespace App\Controller\API\V1\Model\Auth\Response;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'LoginSellerResponse',
    description: 'Response after successful login'
)]
class LoginSellerResponse
{
    public function __construct(
        #[OA\Property(
            description: 'JWT token to use in Authorization header',
            type: 'string',
            example: 'eyJ0eXAiOiJKV1QiLCJhbGci...'
        )]
        public readonly string $token
    ) {}
}