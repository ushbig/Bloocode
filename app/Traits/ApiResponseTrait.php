<?php

namespace App\Traits;

use App\Services\ResponseService;

trait ApiResponseTrait
{
    /**
     * Success response
     */
    protected function success($data = null, $message = null, $code = null)
    {
        return ResponseService::success($data, $message, $code);
    }

    /**
     * Created response
     */
    protected function created($data = null, $message = null)
    {
        return ResponseService::created($data, $message);
    }

    /**
     * No content response
     */
    protected function noContent($message = null)
    {
        return ResponseService::noContent($message);
    }

    /**
     * Bad request response
     */
    protected function badRequest($message = null, $data = null)
    {
        return ResponseService::badRequest($message, $data);
    }

    /**
     * Unauthorised response
     */
    protected function unauthorised($message = null)
    {
        return ResponseService::unauthorised($message);
    }

    /**
     * Invalid credentials response
     */
    protected function invalidCredentials($message = null)
    {
        return ResponseService::invalidCredentials($message);
    }

    /**
     * Forbidden response
     */
    protected function forbidden($message = null)
    {
        return ResponseService::forbidden($message);
    }

    /**
     * Not found response
     */
    protected function notFound($message = null)
    {
        return ResponseService::notFound($message);
    }

    /**
     * Duplicate response
     */
    protected function duplicate($message = null)
    {
        return ResponseService::duplicate($message);
    }

    /**
     * Unprocessable entity response
     */
    protected function unprocessableEntity($data = null, $message = null)
    {
        return ResponseService::unprocessableEntity($data, $message);
    }

    /**
     * Server error response
     */
    protected function serverError($message = null)
    {
        return ResponseService::serverError($message);
    }

    /**
     * Custom response
     */
    protected function custom($code, $status, $message, $successful = false, $data = null, $httpCode = 200)
    {
        return ResponseService::custom($code, $status, $message, $successful, $data, $httpCode);
    }
}
