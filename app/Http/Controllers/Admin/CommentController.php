<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    /**
     * Display a listing of all comments for moderation.
     */
    public function index(): View
    {
        $comments = Comment::query()
            ->with(['user', 'article'])
            ->latest()
            ->paginate(15);

        return view('admin.comments.index', [
            'comments' => $comments,
        ]);
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('status', 'Komentar berhasil dihapus.');
    }
}
