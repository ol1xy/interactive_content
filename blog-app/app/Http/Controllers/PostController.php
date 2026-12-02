<?php

namespace App\Http\Controllers;

use App\Events\PostPublished;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function publicIndex(): View
    {
        $posts = Post::published()
            ->withCount('approvedComments')
            ->latest('published_at')
            ->get();

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        abort_if(!$post->isPublished(), 404);

        $post->load('approvedComments');

        return view('posts.show', compact('post'));
    }

    public function adminIndex(): View
    {
        $posts = Post::withCount('comments')
            ->latest()
            ->get();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);
        $publishData = $this->resolvePublishData($validated);

        $post = Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $publishData['status'],
            'published_at' => $publishData['published_at'],
        ]);

        if ($post->isPublished()) {
            PostPublished::dispatch($post, 'manual');
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Пост создан!');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $wasPublished = $post->isPublished();
        $validated = $this->validatePost($request);
        $publishData = $this->resolvePublishData($validated, $post);

        $post->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $publishData['status'],
            'published_at' => $publishData['published_at'],
        ]);

        if (!$wasPublished && $post->isPublished()) {
            PostPublished::dispatch($post, 'manual');
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Пост обновлён!');
    }

    public function publish(Post $post): RedirectResponse
    {
        $wasPublished = $post->isPublished();

        $post->update([
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        if (!$wasPublished) {
            PostPublished::dispatch($post, 'manual');
        }

        return back()->with('success', "Пост «{$post->title}» опубликован!");
    }

    public function unpublish(Post $post): RedirectResponse
    {
        $post->update([
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);

        return back()->with('success', "Пост «{$post->title}» снят с публикации.");
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $post->delete();

        return back()->with('success', "Пост «{$title}» удалён.");
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'content' => ['required', 'string', 'min:10'],
            'publish_mode' => ['required', 'in:draft,scheduled,published'],
            'published_at' => ['nullable', 'required_if:publish_mode,scheduled', 'date'],
        ], [
            'title.required' => 'Введите заголовок поста.',
            'content.required' => 'Введите текст поста.',
            'published_at.required_if' => 'Укажите дату и время для отложенной публикации.',
        ]);
    }

    private function resolvePublishData(array $validated, ?Post $existingPost = null): array
    {
        return match ($validated['publish_mode']) {
            Post::STATUS_PUBLISHED => [
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => $existingPost?->isPublished()
                    ? ($existingPost->published_at ?? now())
                    : now(),
            ],
            Post::STATUS_SCHEDULED => [
                'status' => Post::STATUS_SCHEDULED,
                'published_at' => Carbon::parse($validated['published_at']),
            ],
            default => [
                'status' => Post::STATUS_DRAFT,
                'published_at' => null,
            ],
        };
    }
}
