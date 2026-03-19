<?php

namespace App\Http\Controllers;

use App\Ai\Agents\ChatAgent;
use App\Http\Requests\AiAgentStreamRequest;
use Illuminate\Support\Facades\DB;

class ChatAgentController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function getConversations()
    {
        $conversations = DB::table('agent_conversations')
            ->where('user_id', auth()->id())
            ->latest()
            ->get(['id', 'title', 'created_at']);

        return response()->json($conversations);
    }

    public function getConversationMessages($id)
    {
        $conv = DB::table('agent_conversations')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();


        $messages = DB::table('agent_conversation_messages')
            ->where('conversation_id', $id)
            ->orderBy('created_at')
            ->get(['role', 'content']);

        return response()->json($messages);
    }

    public function startChat(AiAgentStreamRequest $request)
    {
        // while (ob_get_level() > 0) ob_end_flush();
        return (new ChatAgent)
            ->forUser(auth()->user())
            ->stream($request->message);
    }
    public function continueChat(AiAgentStreamRequest $request, $convId)
    {
        return (new ChatAgent)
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
