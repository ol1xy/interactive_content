<?php

namespace App\Http\Controllers;

use App\Events\CommentSubmitted;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_if(!$post->isPublished(), 404);

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'min:2', 'max:100'],
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'author_name.required' => 'Укажите ваше имя.',
            'body.required' => 'Введите текст комментария.',
        ]);

        $comment = $post->comments()->create([
            'author_name' => $validated['author_name'],
            'body' => $validated['body'],
            'status' => Comment::STATUS_PENDING,
        ]);

        CommentSubmitted::dispatch($comment);

        return back()->with('success', 'Комментарий отправлен и появится после проверки модератором.');
    }

    public function adminIndex(Request $request): View
    {
        $status = $request->query('status');

        $query = Comment::with('post')->latest();

        if (in_array($status, [Comment::STATUS_PENDING, Comment::STATUS_APPROVED, Comment::STATUS_REJECTED], true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        $comments = $query->get();
        $pendingCount = Comment::pending()->count();

        return view('admin.comments.index', compact('comments', 'status', 'pendingCount'));
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => Comment::STATUS_APPROVED]);

        return back()->with('success', 'Комментарий одобрен.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => Comment::STATUS_REJECTED]);

        return back()->with('success', 'Комментарий отклонён.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Комментарий удалён.');
    }
}
