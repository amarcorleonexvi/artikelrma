<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportChatController extends Controller
{
    /**
     * Display the admin customer service inbox.
     */
    public function index(): View
    {
        $threads = User::query()
            ->whereHas('supportMessages')
            ->withCount([
                'supportMessages as unread_count' => fn ($query) => $query->where('is_read_by_admin', false),
            ])
            ->with(['supportMessages' => fn ($query) => $query->latest()->limit(1)])
            ->get()
            ->sortByDesc(fn (User $user) => optional($user->supportMessages->first())->created_at);

        return view('admin.support.index', [
            'threads' => $threads,
        ]);
    }

    /**
     * Display a specific user's customer service conversation thread.
     */
    public function show(User $user): View
    {
        SupportMessage::query()
            ->where('user_id', $user->id)
            ->where('is_read_by_admin', false)
            ->update(['is_read_by_admin' => true]);

        $messages = SupportMessage::query()
            ->with('sender')
            ->where('user_id', $user->id)
            ->oldest()
            ->get();

        return view('admin.support.show', [
            'customer' => $user,
            'messages' => $messages,
        ]);
    }

    /**
     * Return a customer's support chat messages as JSON and mark them read.
     */
    public function messages(User $user): JsonResponse
    {
        SupportMessage::query()
            ->where('user_id', $user->id)
            ->where('is_read_by_admin', false)
            ->update(['is_read_by_admin' => true]);

        $messages = SupportMessage::query()
            ->with('sender:id,name,role')
            ->where('user_id', $user->id)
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
     * Send an admin reply to the customer's support thread.
     */
    public function store(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $message = SupportMessage::create([
            'user_id' => $user->id,
            'sender_id' => $request->user()->id,
            'message' => $validated['message'],
            'is_read_by_admin' => true,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $message->id,
                'message' => $message->message,
                'sender_name' => $request->user()->name,
                'is_admin' => true,
                'time' => $message->created_at->format('H:i'),
            ], 201);
        }

        return redirect()
            ->route('admin.support.show', $user)
            ->with('status', 'Balasan berhasil dikirim.');
    }
}
