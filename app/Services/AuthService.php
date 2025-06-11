<?php

namespace App\Services;

use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class AuthService
{
    protected $authRepository;

    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }


    /**
     * Handles the public registration logic (as a Farmer) and creates a token.
     * @return array Returns user data and token.
     */
    public function registerFarmer(array $data): array
    {
        $data['role'] = User::ROLE_FARMER;
        $data['password'] = Hash::make($data['password']);

        $user = $this->authRepository->createUser($data);
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }
    
    /**
     * Handles the registration logic for special roles (Admin, Partner) and creates a token.
     * @return array Returns user data and token.
     */
    public function createSpecialUser(array $data): array
    {
        $data['password'] = Hash::make($data['password']);

        $user = $this->authRepository->createUser($data);
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Handles user login logic.
     *
     * @param array $credentials The credentials for login.
     * @return array|null Returns user data and token on success, null on failure.
     */
    public function login(array $credentials): ?array
    {
        if (!Auth::attempt($credentials)) {
            return null;
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Menangani logika logout user.
     *
     * @param Request $request Request yang masuk.
     * @return bool
     */
    public function logout(Request $request): bool
    {
        // Revoke token yang digunakan untuk request saat ini
        return $request->user()->currentAccessToken()->delete();
    }
}