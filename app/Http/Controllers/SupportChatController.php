<?php

namespace App\Http\Controllers;

use App\Models\SupportMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportChatController extends Controller
{
    /**
     * Display the customer service chat page for the authenticated user.
     */
    public function index(Request $request): View
    {
        $messages = SupportMessage::query()
            ->with('sender')
            ->where('user_id', $request->user()->id)
            ->oldest()
            ->get();

        return view('support.index', [
            'messages' => $messages,
        ]);
    }

    /**
     * Return the authenticated user's chat messages as JSON for live polling.
     */
    public function messages(Request $request): JsonResponse
    {
        $messages = SupportMessage::query()
            ->with('sender:id,name,role')
            ->where('user_id', $request->user()->id)
            ->oldest()
            ->get()
            ->map(fn (SupportMessage $msg) => [
                'id' => $msg->id,
                'message' => $msg->message,
                'sender_id' => $msg->sender_id,
                'sender_name' => $msg->sender->name,
                'is_admin' => $msg->sender->isAdmin(),
                'time' => $msg->created_at->format('H:i'),
            ]);

        return response()->json(['messages' => $messages]);
    }

    /**
     * Store a new customer service message from the authenticated user.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $message = SupportMessage::create([
            'user_id' => $request->user()->id,
            'sender_id' => $request->user()->id,
            'message' => $validated['message'],
            'is_read_by_admin' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $message->id,
                'message' => $message->message,
                'sender_name' => $request->user()->name,
                'is_admin' => $request->user()->isAdmin(),
                'time' => $message->created_at->format('H:i'),
            ], 201);
        }

        return redirect()
            ->route('support.index')
            ->with('status', 'Pesan berhasil dikirim ke Admin.');
    }
}
