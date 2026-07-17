<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VillageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth');

Route::get('/village', [VillageController::class, 'show'])->middleware(['auth', 'role:admin,editor,viewer']);
Route::post('/village', [VillageController::class, 'update'])->middleware(['auth', 'role:admin,editor']);

Route::get('/admin/dashboard', function () {
    return response()->json(['message' => 'Admin dashboard access granted']);
})->middleware(['auth', 'role:admin']);
