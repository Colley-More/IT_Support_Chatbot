<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\ChatConversation;
use App\Models\ChatMessage;

use App\Services\ChatbotService;

class ChatbotController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | User Chatbot
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $conversation = ChatConversation::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('messages')
            ->latest()
            ->first();

        return view('user.chatbot.index', compact('conversation'));
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Chatbot
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $conversation = ChatConversation::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('messages')
            ->latest()
            ->first();

        return view('admin.chatbot.index', compact('conversation'));
    }

    /*
    |--------------------------------------------------------------------------
    | Agent Chatbot
    |--------------------------------------------------------------------------
    */

    public function agentIndex()
    {
        $conversation = ChatConversation::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('messages')
            ->latest()
            ->first();

        return view('agent.chatbot.index', compact('conversation'));
    }

    /*
    |--------------------------------------------------------------------------
    | Send Chat Message
    |--------------------------------------------------------------------------
    */

    public function send(
        Request $request,
        ChatbotService $chatbot
    ) {

        $request->validate([

            'message' => 'required|string|max:1000',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Get or Create Conversation
        |--------------------------------------------------------------------------
        */

        $conversation = ChatConversation::firstOrCreate(

            [
                'user_id' => Auth::id(),
                'status' => 'active',
            ],

            [
                'title' => 'New Conversation',
            ]

        );

        /*
        |--------------------------------------------------------------------------
        | Save User Message
        |--------------------------------------------------------------------------
        */

        ChatMessage::create([

            'chat_conversation_id' => $conversation->id,

            'sender' => 'user',

            'message' => $request->message,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Run Chatbot
        |--------------------------------------------------------------------------
        */

        $result = $chatbot->handle($request->message);

        $botReply = $result['reply'];

        /*
        |--------------------------------------------------------------------------
        | Save Bot Reply
        |--------------------------------------------------------------------------
        */

        ChatMessage::create([

            'chat_conversation_id' => $conversation->id,

            'sender' => 'bot',

            'message' => $botReply,

        ]);

        /*
        |--------------------------------------------------------------------------
        | AI Ticket Escalation
        |--------------------------------------------------------------------------
        */

        if (!empty($result['needs_ticket']) && $result['needs_ticket']) {

            session()->flash(
                'ticket_question',
                $request->message
            );

            session()->flash(
                'ticket_message',
                $botReply
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Redirect According to User Role
        |--------------------------------------------------------------------------
        */

        return match (Auth::user()->role) {

            'admin' => redirect()
                ->route('admin.chatbot.index'),

            'agent' => redirect()
                ->route('agent.chatbot.index'),

            default => redirect()
                ->route('user.chatbot.index'),

        };
    }
}
