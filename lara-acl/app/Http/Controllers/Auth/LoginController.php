<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\LoginInvalidException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;

class LoginController extends Controller
{
    public function __construct(protected AuthService $authService)
    {
    }

    public function __invoke(LoginRequest $request)
    {
        $input = $request->validated();

        if (!auth()->attempt($input)) {
            throw new LoginInvalidException();
        }

        session()->regenerate();
        $data = $this->authService->login($input['email'], $input['password']);

        return UserResource::make($data['user'])->additional($data['token']);
    }
}
