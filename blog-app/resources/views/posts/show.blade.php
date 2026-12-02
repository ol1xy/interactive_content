@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div style="margin-bottom: 14px;">
        <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm">Ко всем постам</a>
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
        <p class="meta"></p>
    </section>
@endsection
