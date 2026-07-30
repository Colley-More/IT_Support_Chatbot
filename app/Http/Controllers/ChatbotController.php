<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Services\ChatbotService;

class ChatbotController extends Controller
{
    public function index()
    {
        $conversation = ChatConversation::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('messages')
            ->latest()
            ->first();

        return view('user.chatbot.index', compact('conversation'));
    }

    public function adminIndex()
    {
        $conversation = ChatConversation::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('messages')
            ->latest()
            ->first();

        return view('admin.chatbot.index', compact('conversation'));
    }

    public function agentIndex()
    {
        $conversation = ChatConversation::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('messages')
            ->latest()
            ->first();

        return view('agent.chatbot.index', compact('conversation'));
    }

    public function send(Request $request, ChatbotService $chatbot)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $conversation = ChatConversation::firstOrCreate(
            ['user_id' => Auth::id(), 'status' => 'active'],
            ['title'   => 'New Conversation']
        );

        ChatMessage::create([
            'chat_conversation_id' => $conversation->id,
            'sender'               => 'user',
            'message'              => $request->message,
        ]);

        $result   = $chatbot->handle($request->message);
        $botReply = $result['reply'];

        ChatMessage::create([
            'chat_conversation_id' => $conversation->id,
            'sender'               => 'bot',
            'message'              => $botReply,
        ]);

        // Escalate to a support ticket when the AI couldn't resolve the question
        if (!empty($result['needs_ticket'])) {
            session()->flash('ticket_question', $request->message);
            session()->flash('ticket_message', $botReply);
        }

        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.chatbot.index'),
            'agent' => redirect()->route('agent.chatbot.index'),
            default => redirect()->route('user.chatbot.index'),
        };
    }
}
