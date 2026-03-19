<?php

namespace App\Http\Controllers;

use App\Ai\Agents\LegalAgent;
use App\Http\Requests\AiAgentStreamRequest;
use Illuminate\Support\Facades\DB;

class LegalAgentController extends Controller
{
    public function index()
    {
        return view('legal-chat');
    }

    public function getConversations()
    {
        return DB::table('agent_conversations')
            ->where('user_id', auth()->id())
            ->latest()
            ->get(['id', 'title', 'created_at']);
    }

    public function getConversationMessages($id)
    {
        $conv = DB::table('agent_conversations')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();


        return DB::table('agent_conversation_messages')
            ->where('conversation_id', $id)
            ->orderBy('created_at')
            ->get(['role', 'content']);
    }

    public function startChat(AiAgentStreamRequest $request)
    {


        return (new LegalAgent)
            ->forUser(auth()->user())
            ->stream($request->message);
    }

    public function continueChat(AiAgentStreamRequest $request, $convId)
    {
        return (new LegalAgent)
            ->continue($convId, as: auth()->user())
            ->stream($request->message);
    }

    public function deleteConversation($id)
    {
        DB::table('agent_conversations')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return response()->json(['ok' => true]);
    }
}
