<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Permission\PermissionController;
use App\Http\Controllers\PermissionUserController;
use App\Http\Controllers\User\{MeController, UserController};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/', fn () => response()->json(['message' => 'OK']));
Route::post('/login', LoginController::class)->name('auth.login');
Route::post('/logout', LogoutController::class)->name('auth.logout');
Route::get('/me', MeController::class)->name('auth.me');
Route::apiResource('permissions', PermissionController::class);
Route::apiResource('users', UserController::class);
Route::get('users/{user}/permissions', [PermissionUserController::class, 'getPermissionsOfUser'])->name('users.permissions');
Route::post('users/{user}/permissions-sync', [PermissionUserController::class, 'syncPermissionOfUser'])->name('users.permission.sync');