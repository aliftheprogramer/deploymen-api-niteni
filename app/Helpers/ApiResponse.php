<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Http\Resources\Json\ResourceCollection;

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
     * Mengembalikan respons JSON untuk data paginasi dengan metadata di luar.
     * Terintegrasi dengan Laravel API Resources.
     *
     * @param \Illuminate\Pagination\AbstractPaginator|\Illuminate\Http\Resources\Json\ResourceCollection $paginator
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public static function paginate(mixed $paginator, string $message = 'Data retrieved successfully', int $statusCode = 200): JsonResponse
    {
        // Mendapatkan instance paginator asli untuk metadata, bahkan jika dibungkus ResourceCollection
        $metadataPaginator = ($paginator instanceof ResourceCollection)
            ? $paginator->resource
            : $paginator;
        
        if (!($metadataPaginator instanceof AbstractPaginator)) {
            // Jika data yang diberikan bukan instance Paginator, kembalikan error server
            return self::error('Invalid paginated data provided.', null, 500);
        }
        
        // Data yang dikirim adalah koleksi dari resource jika menggunakan ResourceCollection
        $data = ($paginator instanceof ResourceCollection)
            ? $paginator->collection
            : $paginator->items();

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'pagination' => [
                'total' => $metadataPaginator->total(),
                'per_page' => $metadataPaginator->perPage(),
                'current_page' => $metadataPaginator->currentPage(),
                'last_page' => $metadataPaginator->lastPage(),
                'from' => $metadataPaginator->firstItem(),
                'to' => $metadataPaginator->lastItem(),
            ],
        ], $statusCode);
    }
}
