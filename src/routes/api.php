<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\Chat\ChatController;
use App\Http\Controllers\Message\MessageController;
use App\Http\Controllers\User\UserController;

Route::middleware(['auth:sanctum'])->group(function () {
    Broadcast::routes();
});

Route::middleware(['auth:sanctum'])->group(function () {

    // === USER ROUTES ===
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);                // GET /users
        Route::get('/me', [UserController::class, 'me']);                 // GET /users/me
        Route::middleware(['check.user.ownership'])->group(function () {
            Route::get('/{user}', [UserController::class, 'show']);       // GET /users/{id}
            Route::put('/{user}', [UserController::class, 'update']);     // PUT /users/{id}
            Route::delete('/{user}', [UserController::class, 'destroy']); // DELETE /users/{id}
        });
    });

    // === CHAT ROUTES ===
    Route::prefix('chats')->group(function () {
        Route::get('/', [ChatController::class, 'index']);            // GET /chats
        Route::post('/', [ChatController::class, 'store']);           // POST /chats
        Route::get('/{chat}', [ChatController::class, 'show']);       // GET /chats/{id}
        Route::delete('/{chat}', [ChatController::class, 'destroy']); // DELETE /chats/{id}

        // === MESSAGE ROUTES ===
        Route::prefix('{chat}/messages')->scopeBindings()->group(function () {
            Route::get('/', [MessageController::class, 'index']);               // GET /chats/{id}/messages
            Route::post('/', [MessageController::class, 'store']);              // POST /chats/{id}/messages
            Route::delete('/{message}', [MessageController::class, 'destroy']); // DELETE /chats/{id}/messages/{id}
        });
    });
});
