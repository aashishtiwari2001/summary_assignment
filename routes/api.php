<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AuthController;

Route::get('/test', function () {
    return response()->json(['message' => 'Registration is currently disabled. Please contact support.'], 403);
});

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware([
    'auth:sanctum',
    'throttle:60,1'
])->group(function () {
    Route::get('/notes', [NoteController::class, 'index']);
    Route::post('/notes', [NoteController::class, 'store']);
    Route::get('/notes/{note}', [NoteController::class, 'show']);
    Route::put('/notes/{note}', [NoteController::class, 'update']);
    Route::delete('/notes/{note}', [NoteController::class, 'destroy']);

    Route::get('/notes/{note}/summary', [NoteController::class, 'summary']);
    Route::get('/notes/search/embedding', [NoteController::class, 'embedding']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});
