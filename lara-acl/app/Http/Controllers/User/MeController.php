<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;

class MeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum']);
    }
    public function __invoke()
    {
        $user = auth()->user();
        $user->load('permissions');
        return UserResource::make($user);
    }
}
