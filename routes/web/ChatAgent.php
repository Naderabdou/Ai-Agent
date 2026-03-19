<?php

use App\Http\Controllers\ChatAgentController;
use Illuminate\Support\Facades\Route;


Route::prefix('chat-agent')
    ->middleware('auth')
    ->name('chat-agent.')
    ->group(function () {

        Route::get('/', [ChatAgentController::class, 'index'])
            ->name('index');

        Route::get('/conversations', [ChatAgentController::class, 'getConversations'])
            ->name('conversations');

        Route::get('/conversations/{id}/messages', [ChatAgentController::class, 'getConversationMessages'])
            ->name('conversations.messages');

        Route::post('/', [ChatAgentController::class, 'startChat'])
            ->name('start');

        Route::post('/{convId}/continue', [ChatAgentController::class, 'continueChat'])
            ->name('continue');

        Route::delete('/conversations/{id}', [ChatAgentController::class, 'deleteConversation'])
            ->name('delete');
    });
