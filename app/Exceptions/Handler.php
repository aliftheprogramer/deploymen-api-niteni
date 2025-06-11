<?php

namespace App\Exceptions;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
        $this->renderable(function (Throwable $e, $request) {
            // Hanya jalankan handler ini jika request menargetkan API
            if ($request->is('api/*')) {
                return $this->handleApiException($e);
            }
        });
    }

    /**
     * Menangani semua exception untuk API dan mengembalikannya dalam format JSON.
     *
     * @param \Throwable $exception
     * @return \Illuminate\Http\JsonResponse
     */
    private function handleApiException(Throwable $exception): \Illuminate\Http\JsonResponse
    {
        if ($exception instanceof ModelNotFoundException) {
            return ApiResponse::notFound('Sumber daya yang diminta tidak ditemukan.');
        }

        if ($exception instanceof NotFoundHttpException) {
            return ApiResponse::notFound('Endpoint yang diminta tidak ada.');
        }
        
        if ($exception instanceof AuthorizationException) {
            return ApiResponse::forbidden('Anda tidak memiliki hak untuk melakukan aksi ini.');
        }
        
        if ($exception instanceof AuthenticationException) {
            return ApiResponse::unauthorized('Otentikasi dibutuhkan untuk mengakses sumber daya ini.');
        }

        if ($exception instanceof ValidationException) {
            return ApiResponse::validationError($exception->errors(), 'Data yang diberikan tidak valid.');
        }
        
        // Exception lain yang tidak terduga (500 Internal Server Error)
        // Sembunyikan detail error di lingkungan produksi untuk keamanan
        $message = config('app.debug') 
            ? $exception->getMessage() 
            : 'Terjadi kesalahan pada server.';
            
        $statusCode = method_exists($exception, 'getStatusCode') 
            ? $exception->getStatusCode() 
            : 500;

        // Pastikan status code valid
        if ($statusCode < 100 || $statusCode >= 600) {
            $statusCode = 500;
        }

        return ApiResponse::error($message, null, $statusCode);
    }
}
