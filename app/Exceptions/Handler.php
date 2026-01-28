<?php

namespace App\Exceptions;

use App\Services\ResponseService;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed when validating.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into a response.
     */
    public function render($request, Throwable $exception)
    {
        // Check if this is an API request (match on Accept header, route pattern, or URI)
        $uri = $request->getRequestUri();
        $isApiRequest = $request->expectsJson() || $request->is('api/*') || str_starts_with($uri, '/api') || str_contains($uri, '/api/');

        if ($isApiRequest) {
            // Handle NotFoundHttpException (from Model binding)
            if ($exception instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException ||
                $exception instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json([
                    'code' => 40400,
                    'status' => 'not_found',
                    'message' => 'Resource not found.',
                    'successful' => false,
                    'data' => null,
                ], 404);
            }

            // Handle validation exceptions
            if ($exception instanceof ValidationException) {
                return response()->json([
                    'code' => 42200,
                    'status' => 'unprocessable_entity',
                    'message' => 'Validation failed. Please check the errors.',
                    'successful' => false,
                    'data' => $exception->errors(),
                ], 422);
            }

            // Handle authentication exception
            if ($exception instanceof \Illuminate\Auth\AuthenticationException) {
                return response()->json([
                    'code' => 40100,
                    'status' => 'unauthorised',
                    'message' => 'Authentication required.',
                    'successful' => false,
                    'data' => null,
                ], 401);
            }

            // Handle authorization exception
            if ($exception instanceof \Illuminate\Auth\Access\AuthorizationException) {
                return response()->json([
                    'code' => 40300,
                    'status' => 'forbidden',
                    'message' => $exception->getMessage() ?: 'Forbidden.',
                    'successful' => false,
                    'data' => null,
                ], 403);
            }

            // Handle Throttle
            if ($exception instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException) {
                return response()->json([
                    'code' => 40000,
                    'status' => 'bad_request',
                    'message' => 'Too many requests. Please try again later.',
                    'successful' => false,
                    'data' => null,
                ], 429);
            }
        }

        return parent::render($request, $exception);
    }
}
