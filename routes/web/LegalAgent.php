<?php

use App\Http\Controllers\LegalAgentController;
use Illuminate\Support\Facades\Route;

Route::prefix('legal-chat')->middleware('auth')->group(function () {
    Route::get('/', [LegalAgentController::class, 'index'])->name('legal-chat.index');
    Route::get('/conversations', [LegalAgentController::class, 'getConversations'])->name('legal-chat.conversations');
    Route::get('/conversations/{id}/messages', [LegalAgentController::class, 'getConversationMessages'])->name('legal-chat.conversation.messages');
    Route::post('/', [LegalAgentController::class, 'startChat'])->name('legal-chat.start');
    Route::post('/{convId}/continue', [LegalAgentController::class, 'continueChat'])->name('legal-chat.continue');
    Route::delete('/conversations/{id}', [LegalAgentController::class, 'deleteConversation'])->name('legal-chat.delete');
});
