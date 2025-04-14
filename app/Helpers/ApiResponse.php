<?php

namespace App\Helpers;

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
    public static function success($data = null, $message = 'Success', $statusCode = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Mengembalikan respons JSON untuk kesalahan.
     *
     * @param string $message
     * @param int $statusCode
     * @param array|null $errors
     * @return \Illuminate\Http\JsonResponse
     */
    public static function error($errors = null, $message = 'Error', $statusCode = 400)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $statusCode);
    }

    /**
     * Mengembalikan respons JSON untuk data paginasi dengan metadata di luar.
     *
     * @param \Illuminate\Pagination\LengthAwarePaginator $paginator
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    public static function paginate($paginator, $message = 'Data retrieved successfully', $statusCode = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $paginator->items(), // Data halaman saat ini
            'pagination' => [
                'total' => $paginator->total(),         // Total semua data
                'per_page' => $paginator->perPage(),   // Jumlah data per halaman
                'current_page' => $paginator->currentPage(), // Halaman saat ini
                'last_page' => $paginator->lastPage(), // Halaman terakhir
                'from' => $paginator->firstItem(),     // Nomor item pertama di halaman ini
                'to' => $paginator->lastItem(),        // Nomor item terakhir di halaman ini
            ],
        ], $statusCode);
    }
}