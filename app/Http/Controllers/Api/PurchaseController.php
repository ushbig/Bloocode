<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Actions\GetProductAction;
use App\Http\Controllers\Controller;
use App\Actions\ProcessPurchaseAction;
use App\Actions\GetUserPurchasesAction;
use App\Actions\ServeProductFileAction;
use App\Http\Resources\PurchaseResource;
use App\Actions\GenerateDownloadUrlAction;

class PurchaseController extends Controller
{
    use ApiResponseTrait;
    public function __construct(
        private ProcessPurchaseAction $processPurchaseAction,
        private GetUserPurchasesAction $getUserPurchasesAction,
        private GenerateDownloadUrlAction $generateDownloadUrlAction,
        private ServeProductFileAction $serveProductFileAction,
        private GetProductAction $getProductAction
    ) {}

    /**
     * @OA\Post(
     *     path="/v1/products/{id}/checkout",
     *     operationId="checkout",
     *     tags={"Purchases"},
     *     summary="Purchase a product",
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent()),
     *     @OA\Response(response=201, description="Purchase completed")
     * )
     */
    public function checkout(Request $request, $product)
    {
        $product = $this->getProductAction->execute($product);
        if (!$product) {
            return $this->notFound('Product not found');
        }
        $purchase = $this->processPurchaseAction->execute(
            $request->user()->id,
            $product
        );

        $isNew = $purchase->wasRecentlyCreated;

        return $this->created(
            new PurchaseResource($purchase->load('product')),
            $isNew ? 'Purchase completed successfully' : 'Product already purchased'
        );
    }

    /**
     * @OA\Get(
     *     path="/v1/library",
     *     operationId="getLibrary",
     *     tags={"Purchases"},
     *     summary="Get user's purchase library",
     *     security={{"sanctumAuth":{}}},
     *     @OA\Response(response=200, description="User's purchases")
     * )
     */
    public function library(Request $request)
    {
        $purchases = $this->getUserPurchasesAction->execute($request->user()->id);

        return $this->success(
            PurchaseResource::collection($purchases),
            'Purchase library retrieved successfully'
        );
    }

    /**
     * @OA\Get(
     *     path="/v1/products/{id}/download",
     *     operationId="download",
     *     tags={"Purchases"},
     *     summary="Get download URL for purchased product",
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Download URL generated")
     * )
     */
    public function download(Request $request, Product $productId)
    {
        $product = $this->getProductAction->execute($productId);
        if (!$product) {
            return $this->notFound('Product not found');
        }
        $downloadData = $this->generateDownloadUrlAction->execute(
            $request->user()->id,
            $product
        );

        if (!$downloadData) {
            return $this->forbidden('You have not purchased this product or no file is available');
        }

        return $this->success($downloadData, 'Download URL generated successfully');
    }

    /**
     * @OA\Get(
     *     path="/download/{product}/{file}",
     *     operationId="serveFile",
     *     tags={"Purchases"},
     *     summary="Download product file via signed URL",
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="product", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Parameter(name="file", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="File download")
     * )
     */
    public function serveFile(Request $request,  $productId, $fileId)
    {
        $product = $this->getProductAction->execute($productId);
        if (!$product) {
            return $this->notFound('Product not found');
        }
        // Verify signature
        if (!$request->hasValidSignature()) {
            abort(403, 'Invalid or expired download link');
        }

        return $this->serveProductFileAction->execute(
            $request->user()->id,
            $product,
            $fileId
        );
    }
}
