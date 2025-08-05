<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Exceptions\LoginInvalidException;
use App\Repositories\UserRepository;

class AuthService
{
    /**
     * @throws LoginInvalidException
     */
    public function __construct(private UserRepository $userRepository)
    {}    
    public function login($email, $password)
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            throw new LoginInvalidException();
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;
        return [
            'user' => $user,
            'token' => ['token' => $token],
        ];
    }
}