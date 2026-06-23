<?php

namespace App\Controller\API\V1;

use App\Bus\CommandBus;
use App\Bus\QueryBus;
use App\Command\Product\CreateProductCommand;
use App\Command\Product\DeleteProductCommand;
use App\Command\Product\UpdateProductCommand;
use App\Controller\API\V1\Model\Product\Request\CreateProductRequest;
use App\Controller\API\V1\Model\Product\Request\UpdateProductRequest;
use App\Entity\Seller;
use App\Query\Product\GetProductQuery;
use App\Query\Product\ListProductsQuery;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/v1/products')]
#[IsGranted('ROLE_SELLER')]
#[OA\Tag(name: 'Products')]
class ProductController extends AbstractController
{
    public function __construct(
        private CommandBus $commandBus,
        private QueryBus   $queryBus
    ) {}

    #[Route('', name: 'api_v1_product_list', methods: ['GET'])]
    #[OA\Get(
        path: '/api/v1/products',
        summary: 'List all products for authenticated seller',
        security: [['Bearer' => []]]
    )]
    #[OA\Response(
        response: 200,
        description: 'List of products',
        content: new OA\JsonContent(ref: '#/components/schemas/ProductListResponse')
    )]
    #[OA\Response(response: 401, description: 'Unauthorized')]
    public function list(): JsonResponse
    {
        /** @var Seller $seller */
        $seller = $this->getUser();

        $result = $this->queryBus->dispatch(
            new ListProductsQuery(
                sellerId: $seller->getId()
            )
        );

        return $this->json($result);
    }

    #[Route('', name: 'api_v1_product_create', methods: ['POST'])]
    #[OA\Post(
        path: '/api/v1/products',
        summary: 'Create a new product',
        security: [['Bearer' => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/CreateProductRequest')
    )]
    #[OA\Response(
        response: 200,
        description: 'Product created successfully',
        content: new OA\JsonContent(ref: '#/components/schemas/ProductResponse')
    )]
    #[OA\Response(response: 401, description: 'Unauthorized')]
    #[OA\Response(response: 422, description: 'Validation error')]
    public function create(
        #[MapRequestPayload] CreateProductRequest $request
    ): JsonResponse {
        /** @var Seller $seller */
        $seller = $this->getUser();

        $result = $this->commandBus->dispatch(
            new CreateProductCommand(
                name:     $request->name,
                price:    $request->price,
                sellerId: $seller->getId()
            )
        );

        return $this->json(
            $result->result(),
            $result->code()
        );
    }

    #[Route('/{id}', name: 'api_v1_product_get', methods: ['GET'])]
    #[OA\Get(
        path: '/api/v1/products/{id}',
        summary: 'Get a product by ID',
        security: [['Bearer' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(
        response: 200,
        description: 'Product details',
        content: new OA\JsonContent(ref: '#/components/schemas/ProductResponse')
    )]
    #[OA\Response(response: 401, description: 'Unauthorized')]
    #[OA\Response(response: 404, description: 'Product not found')]
    public function get(int $id): JsonResponse
    {
        /** @var Seller $seller */
        $seller = $this->getUser();

        $result = $this->queryBus->dispatch(
            new GetProductQuery(
                id:       $id,
                sellerId: $seller->getId()
            )
        );

        return $this->json($result);
    }

    #[Route('/{id}', name: 'api_v1_product_update', methods: ['PUT'])]
    #[OA\Put(
        path: '/api/v1/products/{id}',
        summary: 'Update a product',
        security: [['Bearer' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: '#/components/schemas/UpdateProductRequest')
    )]
    #[OA\Response(
        response: 200,
        description: 'Product updated successfully',
        content: new OA\JsonContent(ref: '#/components/schemas/ProductResponse')
    )]
    #[OA\Response(response: 401, description: 'Unauthorized')]
    #[OA\Response(response: 403, description: 'Access denied')]
    #[OA\Response(response: 404, description: 'Product not found')]
    #[OA\Response(response: 422, description: 'Validation error')]
    public function update(
        int $id,
        #[MapRequestPayload] UpdateProductRequest $request
    ): JsonResponse {
        /** @var Seller $seller */
        $seller = $this->getUser();

        $result = $this->commandBus->dispatch(
            new UpdateProductCommand(
                id:       $id,
                name:     $request->name,
                price:    $request->price,
                sellerId: $seller->getId()
            )
        );

        return $this->json(
            $result->result(),
            $result->code()
        );
    }

    #[Route('/{id}', name: 'api_v1_product_delete', methods: ['DELETE'])]
    #[OA\Delete(
        path: '/api/v1/products/{id}',
        summary: 'Delete a product',
        security: [['Bearer' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Product deleted successfully')]
    #[OA\Response(response: 401, description: 'Unauthorized')]
    #[OA\Response(response: 403, description: 'Access denied')]
    #[OA\Response(response: 404, description: 'Product not found')]
    public function delete(int $id): JsonResponse
    {
        /** @var Seller $seller */
        $seller = $this->getUser();

        $result = $this->commandBus->dispatch(
            new DeleteProductCommand(
                id:       $id,
                sellerId: $seller->getId()
            )
        );

        return $this->json(
            $result->result(),
            $result->code()
        );
    }
}