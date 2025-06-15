<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Helpers\ApiResponse;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule; 
use App\Models\User; 

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    
    /**
     * Endpoint for public user registration (as a Farmer).
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'email' => 'nullable|string|email|max:255|unique:users',
            'phone_number' => 'required|string|unique:users,phone_number',
            'address' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return ApiResponse::validationError($validator->errors());
        }

        try {
            $result = $this->authService->registerFarmer($validator->validated());
            return ApiResponse::created([
                'access_token' => $result['token'],
                'token_type' => 'Bearer',
                'user' => new UserResource($result['user'])
            ], 'Registration as a farmer was successful.');
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred during registration.', null, 500);
        }
    }

    /**
     * Endpoint for special user registration (by a Partner).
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
            ], 'User with a special role was created successfully.');
        } catch (\Exception $e) {
            return ApiResponse::error('An error occurred while creating the user.', null, 500);
        }
    }

    /**
     * Login endpoint for users (using email or phone number).
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'identifier' => 'required|string', // Can be email or phone number
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return ApiResponse::validationError($validator->errors());
        }

        $credentials = $request->only('identifier', 'password');

        // Determine the login field (email or phone_number)
        $loginField = filter_var($credentials['identifier'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone_number';

        // Prepare credentials for Auth::attempt
        $authCredentials = [
            $loginField => $credentials['identifier'],
            'password' => $credentials['password']
        ];

        $result = $this->authService->login($authCredentials);

        if (!$result) {
            return ApiResponse::unauthorized('Login credentials do not match our records.');
        }

        return ApiResponse::success('Login successful.', [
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
}