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
     * Menangani logika registrasi user baru.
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
     * Menangani logika registrasi untuk peran khusus.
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
     * Menangani logika login user.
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
     */
    public function logout(Request $request): bool
    {
        return $request->user()->currentAccessToken()->delete();
    }
    
    /**
     * Menangani logika pembaruan profil pengguna.
     */
    public function updateProfile(User $user, array $data): bool
    {
        // Jika password baru diberikan, hash password tersebut.
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->authRepository->updateUser($user, $data);
    }
}