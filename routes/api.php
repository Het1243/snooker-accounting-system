<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\FrameController;

// 1. Auth & Login Routes
Route::post('/auth/login', [\App\Http\Controllers\AuthController::class, 'login']);

// 2. Player Registration (Iska POST hona ZAROORI hai, yahan pehle GET ya gadbad thi)
Route::post('/player/register', [PlayerController::class, 'registerPlayer']);

// 3. Dropdown ke liye saare players lane ka route (GET method)
// Line 16 ko badal kar aisa kar do
Route::get('/players', [PlayerController::class, 'getAllPlayers']);

// 4. Admin Dashboard se Frame save karne ka route (POST method)
Route::post('/frames/store', [FrameController::class, 'store']);

// 5. Player Dashboard sync routes
Route::get('/player/dashboard/{email}', [PlayerController::class, 'getDashboardData']);

Route::post('/admin/update-profile', [\App\Http\Controllers\AuthController::class, 'updateAdminProfile']);