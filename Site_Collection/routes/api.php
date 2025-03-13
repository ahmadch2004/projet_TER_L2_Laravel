<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ObjetController;



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        "status" => "success",
        "user" => $request->user()
    ]);
});

Route::post('/login', [AuthController::class, 'login']);

Route::get('/user/{id}/collections', [CollectionController::class, 'getUserCollections']);
Route::post('/collections/{id}/objet', [ObjetController::class, 'createFromApi']);

Route::get('/test/{id}', function (int $id ) {
    return response()->json([
        'status' => 'success',
        'message' => 'Ceci est un test !',
        'data' => $id,
    ], 200);
});