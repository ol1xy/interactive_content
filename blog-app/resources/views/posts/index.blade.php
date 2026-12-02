@extends('layouts.app')

@section('title', 'Лента блога')

@section('content')
    <div class="page-header">
        <h1>Публикации блога</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Написать пост</a>
    </div>

    @forelse ($posts as $post)
        <article class="card">
            <h2 class="post-title">
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h2>
            <div class="meta">
                Опубликовано: {{ $post->published_at?->format('d.m.Y H:i') ?? '—' }}
                · Комментариев: {{ $post->approved_comments_count }}
            </div>
            <p>{{ \Illuminate\Support\Str::limit($post->content, 240) }}</p>
            <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary btn-sm">Читать полностью</a>
        </article>
    @empty
        <div class="card empty-state">
            Пока нет ни одной опубликованной статьи. Перейдите в «Управление постами», чтобы создать или опубликовать первую запись.
        </div>
    @endforelse
@endsection
