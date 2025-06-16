<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Helpers\ApiResponse;
use App\Http\Resources\UserResource;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\RegisterRequest; // <-- Impor request baru
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Endpoint untuk registrasi user.
     * PERUBAHAN: Menggunakan RegisterRequest untuk validasi otomatis.
     */
    public function register(RegisterRequest $request)
    {
        try {
            $result = $this->authService->registerFarmer($request->validated());
            return ApiResponse::created([
                'access_token' => $result['token'],
                'token_type' => 'Bearer',
                'user' => new UserResource($result['user'])
            ], 'Registrasi berhasil.');
        } catch (\Exception $e) {
            // Sebaiknya log error di sini: Log::error($e->getMessage());
            return ApiResponse::error('Terjadi kesalahan saat registrasi.', null, 500);
        }
    }

    /**
     * Endpoint untuk registrasi peran khusus.
     */
    public function registerSpecialUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'phone_number' => 'required|string|unique:users,phone_number',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PARTNER])]
        ]);

        if ($validator->fails()) {
            return ApiResponse::validationError($validator->errors());
        }

        try {
            $result = $this->authService->createSpecialUser($validator->validated());
            return ApiResponse::created([
                'access_token' => $result['token'],
                'token_type' => 'Bearer',
                'user' => new UserResource($result['user'])
            ], 'User dengan peran khusus berhasil dibuat.');
        } catch (\Exception $e) {
            return ApiResponse::error('Terjadi kesalahan saat membuat user.', null, 500);
        }
    }

    /**
     * Endpoint untuk login.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return ApiResponse::validationError($validator->errors());
        }

        $loginField = filter_var($request->identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone_number';

        $authCredentials = [
            $loginField => $request->identifier,
            'password' => $request->password
        ];

        $result = $this->authService->login($authCredentials);

        if (!$result) {
            return ApiResponse::unauthorized('Kredensial login tidak cocok.');
        }

        return ApiResponse::success('Login berhasil.', [
            'access_token' => $result['token'],
            'token_type' => 'Bearer',
            'user' => new UserResource($result['user'])
        ]);
    }

    /**
     * Endpoint untuk logout.
     */
    public function logout(Request $request)
    {
        $this->authService->logout($request);
        return ApiResponse::success('Logout berhasil.');
    }

    /**
     * Endpoint untuk mendapatkan data user yang sedang login.
     */
    public function me(Request $request)
    {
        return ApiResponse::success('Data user berhasil diambil.', new UserResource($request->user()));
    }

    /**
     * Endpoint untuk memperbarui profil user yang sedang login.
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        
        $this->authService->updateProfile($user, $request->validated());

        return ApiResponse::success('Profil berhasil diperbarui.', new UserResource($user->fresh()));
    }
}