<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BotController;
use App\Http\Controllers\AuthController;

Route::get('/', [BotController::class, 'landing'])->name('landing');
Route::get('/pricing', [BotController::class, 'pricing'])->name('pricing');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [BotController::class, 'dashboard'])->name('dashboard');
    Route::post('/bots', [BotController::class, 'store'])->name('bots.store');
    Route::get('/bots/{bot}', [BotController::class, 'show'])->name('bots.show');
    Route::post('/bots/{bot}/responses', [BotController::class, 'addResponse'])->name('bots.responses');
    Route::delete('/responses/{response}', [BotController::class, 'deleteResponse'])->name('responses.delete');
    Route::delete('/bots/{bot}', [BotController::class, 'destroy'])->name('bots.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Webhook
Route::post('/webhook/{bot}', function (\App\Models\Bot $bot) {
    $data = request()->all();
    $message = $data['message'] ?? '';
    
    $response = $bot->responses()
        ->where('keyword', 'LIKE', '%' . $message . '%')
        ->orderBy('priority', 'desc')
        ->first();

    return response()->json([
        'reply' => $response ? $response->response : 'Danke für Ihre Nachricht!'
    ]);
});
