<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        "status" => "success",
        "user" => $request->user()
    ]);
});

Route::post('/login', [AuthController::class, 'login']);
