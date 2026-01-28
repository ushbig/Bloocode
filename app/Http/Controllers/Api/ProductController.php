<?php

namespace App\Http\Controllers\Api;

use App\Actions\CreateProductAction;
use App\Actions\DeleteProductAction;
use App\Actions\GetProductsAction;
use App\Actions\GetUserProductsAction;
use App\Actions\UpdateProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Actions\GetProductAction;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponseTrait;
    public function __construct(
        private GetProductsAction $getProductsAction,
        private GetUserProductsAction $getUserProductsAction,
        private CreateProductAction $createProductAction,
        private UpdateProductAction $updateProductAction,
        private DeleteProductAction $deleteProductAction,
        private GetProductAction $getProductAction
    ) {}

    /**
     * @OA\Get(
     *     path="/v1/products",
     *     operationId="getProducts",
     *     tags={"Products"},
     *     summary="Get all products",
     *     @OA\Parameter(name="status", in="query", description="Filter by status", @OA\Schema(type="string")),
     *     @OA\Parameter(name="min_price", in="query", description="Minimum price", @OA\Schema(type="number")),
     *     @OA\Parameter(name="max_price", in="query", description="Maximum price", @OA\Schema(type="number")),
     *     @OA\Parameter(name="sort_by", in="query", description="Sort by field", @OA\Schema(type="string")),
     *     @OA\Parameter(name="sort_order", in="query", description="Sort order", @OA\Schema(type="string", enum={"asc","desc"})),
     *     @OA\Response(response=200, description="List of products")
     * )
     */
    public function index(Request $request)
    {
        $filters = [
            'status' => $request->get('status'),
            'min_price' => $request->get('min_price'),
            'max_price' => $request->get('max_price'),
        ];

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $products = $this->getProductsAction->execute(
            array_filter($filters),
            $sortBy,
            $sortOrder
        );

        return $this->success(
            ProductResource::collection($products),
            'Products retrieved successfully'
        );
    }

    /**
     * @OA\Post(
     *     path="/v1/products",
     *     operationId="createProduct",
     *     tags={"Products"},
     *     summary="Create a new product",
     *     security={{"sanctumAuth":{}}},
     *     @OA\RequestBody(required=true, @OA\JsonContent()),
     *     @OA\Response(response=201, description="Product created successfully")
     * )
     */
    public function store(StoreProductRequest $request)
    {
        $product = $this->createProductAction->execute(
            $request->user()->id,
            $request->validated(),
            $request->file('file')
        );

        return $this->created(
            new ProductResource($product),
            'Product created successfully'
        );
    }

    /**
     * @OA\Get(
     *     path="/v1/products/{id}",
     *     operationId="getProduct",
     *     tags={"Products"},
     *     summary="Get a product by ID",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Product details")
     * )
     */
    public function show(Request $request, $productId)
    {
        $product = $this->getProductAction->execute($productId);
        if (!$product) {
            return $this->notFound('Product not found');
        }

        return $this->success(
            new ProductResource($product),
            'Product retrieved successfully'
        );
    }

    /**
     * @OA\Put(
     *     path="/v1/products/{id}",
     *     operationId="updateProduct",
     *     tags={"Products"},
     *     summary="Update a product",
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Product updated successfully")
     * )
     */
    public function update(UpdateProductRequest $request, $productId)
    {
        $product = $this->getProductAction->execute($productId);
        if (!$product) {
            return $this->notFound('Product not found');
        }
        $product = $this->updateProductAction->execute(
            $product,
            $request->user()->id,
            $request->only(['title', 'description', 'price', 'status']),
            $request->file('file')
        );

        return $this->success(
            new ProductResource($product),
            'Product updated successfully'
        );
    }

    /**
     * @OA\Delete(
     *     path="/v1/products/{id}",
     *     operationId="deleteProduct",
     *     tags={"Products"},
     *     summary="Delete a product",
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Product deleted successfully")
     * )
     */
    public function destroy(Request $request, $productId)
    {
        $product = $this->getProductAction->execute($productId);
        if (!$product) {
            return $this->notFound('Product not found');
        }
        $this->deleteProductAction->execute($product, $request->user()->id);

        return $this->success(null, 'Product deleted successfully');
    }

    /**
     * @OA\Get(
     *     path="/v1/my-products",
     *     operationId="getMyProducts",
     *     tags={"Products"},
     *     summary="Get creator's products",
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(response=200, description="Creator's products list")
     * )
     */
    public function myProducts(Request $request)
    {
        $products = $this->getUserProductsAction->execute($request->user()->id);

        return $this->success(
            ProductResource::collection($products),
            'Your products retrieved successfully'
        );
    }
}
