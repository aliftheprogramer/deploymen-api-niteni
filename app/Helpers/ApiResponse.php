<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Pagination\CursorPaginator;

class ApiResponse
{
    /**
     * Mengembalikan respons JSON untuk keberhasilan.
     *
     * @param string $message
     * @param mixed $data
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public static function success(string $message = 'Success', mixed $data = null, int $statusCode = 200): JsonResponse
    {
        $response = [
            'status' => 'success',
            'message' => $message,
        ];
        
        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Mengembalikan respons JSON untuk kesalahan.
     *
     * @param string $message
     * @param int $statusCode
     * @param array|null $errors
     * @return \Illuminate\Http\JsonResponse
     */
    public static function error(string $message = 'Error', mixed $errors = null, int $statusCode = 400): JsonResponse
    {
        $response = [
            'status' => 'error',
            'message' => $message,
        ];

        if (!is_null($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Mengembalikan respons untuk resource yang berhasil dibuat.
     *
     * @param mixed $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function created(mixed $data, string $message = 'Resource created successfully'): JsonResponse
    {
        return self::success($message, $data, 201);
    }

    /**
     * Mengembalikan respons untuk aksi yang berhasil tanpa konten body.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public static function noContent(): JsonResponse
    {
        return response()->json(null, 204);
    }

    /**
     * Mengembalikan respons "Not Found".
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return self::error($message, null, 404);
    }
    
    /**
     * Mengembalikan respons untuk kesalahan validasi.
     *
     * @param array $errors Data error dari $validator->errors()
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function validationError(mixed $errors, string $message = 'Validation failed'): JsonResponse
    {
        return self::error($message, $errors, 422);
    }

    /**
     * Mengembalikan respons untuk kesalahan otorisasi (user terautentikasi tapi tidak punya hak).
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function forbidden(string $message = 'This action is unauthorized.'): JsonResponse
    {
        return self::error($message, null, 403);
    }
    
    /**
     * Mengembalikan respons untuk kesalahan autentikasi (user tidak login).
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function unauthorized(string $message = 'Authentication required.'): JsonResponse
    {
        return self::error($message, null, 401);
    }

    /**
     * (BARU) Mengembalikan respons JSON untuk Cursor Pagination dengan format kustom.
     *
     * @param \Illuminate\Contracts\Pagination\CursorPaginator $paginator
     * @param mixed $data
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public static function cursor(CursorPaginator $paginator, mixed $data, string $message = 'Data retrieved successfully', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'paging' => [
                'has_next_page' => $paginator->hasMorePages(),
                'has_prev_page' => !$paginator->onFirstPage(),
                'cursors' => [
                    'next' => $paginator->nextCursor()?->encode(),
                    'prev' => $paginator->previousCursor()?->encode(),
                ]
            ],
            'links' => [
                'next' => $paginator->nextPageUrl(),
                'prev' => $paginator->previousPageUrl(),
            ]
        ], $statusCode);
    }
}
