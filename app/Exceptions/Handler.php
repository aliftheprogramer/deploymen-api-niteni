<?php

namespace App\Exceptions;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Http\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;


class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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

    public function render($request, Throwable $exception)
    {
        // Tangani ModelNotFoundException (404)
        if ($exception instanceof ModelNotFoundException) {
            return ApiResponse::error(
                'Data tidak ditemukan.',
                null,
                Response::HTTP_NOT_FOUND
            );
        }

        // Tangani ValidationException (422)
        if ($exception instanceof ValidationException) {
            return ApiResponse::error(
                $exception->errors(),
                $exception->getMessage(),
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        // Get status code safely
        $statusCode = $exception instanceof HttpException
            ? $exception->getStatusCode()
            : Response::HTTP_INTERNAL_SERVER_ERROR;

        // Return standardized error response
        return ApiResponse::error(
            null,
            $exception->getMessage(),
            $statusCode
        );
    }
}
