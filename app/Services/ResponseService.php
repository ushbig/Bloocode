<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;

class ResponseService
{
    /**
     * Success response
     */
    public static function success($data = null, $message = null, $code = null): JsonResponse
    {
        $response = config('responses.api.success');

        if ($message) {
            $response['message'] = $message;
        }

        if ($code) {
            $response['code'] = $code;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        if ($data !== null) {
            $body['data'] = $data;
        }

        return response()->json($body, 200);
    }

    /**
     * Created response (201)
     */
    public static function created($data = null, $message = null): JsonResponse
    {
        $response = config('responses.api.created');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        if ($data !== null) {
            $body['data'] = $data;
        }

        return response()->json($body, 201);
    }

    /**
     * No content response (204)
     */
    public static function noContent($message = null): JsonResponse
    {
        $response = config('responses.api.no_content');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        return response()->json($body, 204);
    }

    /**
     * Bad request response (400)
     */
    public static function badRequest($message = null, $data = null): JsonResponse
    {
        $response = config('responses.api.bad_request');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        if ($data !== null) {
            $body['data'] = $data;
        }

        return response()->json($body, 400);
    }

    /**
     * Unauthorised response (401)
     */
    public static function unauthorised($message = null): JsonResponse
    {
        $response = config('responses.api.unauthorised');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        return response()->json($body, 401);
    }

    /**
     * Invalid credentials response (401)
     */
    public static function invalidCredentials($message = null): JsonResponse
    {
        $response = config('responses.api.invalid_credentials');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        return response()->json($body, 401);
    }

    /**
     * Forbidden response (403)
     */
    public static function forbidden($message = null): JsonResponse
    {
        $response = config('responses.api.forbidden');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        return response()->json($body, 403);
    }

    /**
     * Not found response (404)
     */
    public static function notFound($message = null): JsonResponse
    {
        $response = config('responses.api.not_found');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        return response()->json($body, 404);
    }

    /**
     * Duplicate response (409)
     */
    public static function duplicate($message = null): JsonResponse
    {
        $response = config('responses.api.duplicate');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        return response()->json($body, 409);
    }

    /**
     * Unprocessable entity response (422)
     */
    public static function unprocessableEntity($data = null, $message = null): JsonResponse
    {
        $response = config('responses.api.unprocessable_entity');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        if ($data !== null) {
            $body['data'] = $data;
        }

        return response()->json($body, 422);
    }

    /**
     * Server error response (500)
     */
    public static function serverError($message = null): JsonResponse
    {
        $response = config('responses.api.server_error');

        if ($message) {
            $response['message'] = $message;
        }

        $body = [
            'code' => $response['code'],
            'status' => $response['status'],
            'message' => $response['message'],
            'successful' => $response['successful'],
        ];

        return response()->json($body, 500);
    }

    /**
     * Custom response
     */
    public static function custom($code, $status, $message, $successful = false, $data = null, $httpCode = 200): JsonResponse
    {
        $body = [
            'code' => $code,
            'status' => $status,
            'message' => $message,
            'successful' => $successful,
        ];

        if ($data !== null) {
            $body['data'] = $data;
        }

        return response()->json($body, $httpCode);
    }
}
