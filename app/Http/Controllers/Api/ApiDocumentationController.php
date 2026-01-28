<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;

/**
 * @OA\Info(
 *     title="Techni API",
 *     version="1.0.0",
 *     description="API documentation for Techni - Digital Product Marketplace",
 *     contact={
 *         "name": "Techni Support"
 *     }
 * )
 * @OA\Server(
 *     url="http://localhost:8888/api",
 *     description="Local development server"
 * )
 * @OA\SecurityScheme(
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="token",
 *     securityScheme="sanctumAuth"
 * )
 */
class ApiDocumentationController extends Controller
{
    // This controller is used only for OpenAPI annotations
}
