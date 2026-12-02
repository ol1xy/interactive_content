@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm">← Ко всем постам</a>
    </div>

    <article class="card">
        <h1 style="margin: 0 0 8px;">{{ $post->title }}</h1>
        <div class="meta">
            Опубликовано: {{ $post->published_at?->format('d.m.Y H:i') ?? '—' }}
        </div>
        <div class="post-content">{{ $post->content }}</div>
    </article>

    <section class="card">
        <h2 style="margin-top: 0;">Комментарии ({{ $post->approvedComments->count() }})</h2>

        @forelse ($post->approvedComments as $comment)
            <div style="border-bottom: 1px solid #e5e7eb; padding: 12px 0;">
                <div class="meta" style="margin-bottom: 4px;">
                    <strong>{{ $comment->author_name }}</strong> · {{ $comment->created_at->format('d.m.Y H:i') }}
                </div>
                <div class="post-content">{{ $comment->body }}</div>
            </div>
        @empty
            <p class="meta">Одобренных комментариев пока нет. Будьте первым!</p>
        @endforelse

        <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 20px 0;">

        <h3 style="margin-top: 0;">Оставить комментарий</h3>
        <p class="meta">Комментарий появится на сайте после проверки модератором.</p>

        <form action="{{ route('posts.comments.store', $post) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="author_name">Ваше имя</label>
                <input
                    id="author_name"
                    type="text"
                    name="author_name"
                    class="form-control"
                    value="{{ old('author_name') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="body">Комментарий</label>
                <textarea
                    id="body"
                    name="body"
                    rows="3"
                    class="form-control"
                    required
                >{{ old('body') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Отправить на модерацию</button>
        </form>
    </section>
@endsection
