<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LogoutController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum']);
    }
    
    public function __invoke()
    {
        auth()->user()->tokens()->delete();
        return response()->json([], Response::HTTP_NO_CONTENT);
    }
}
