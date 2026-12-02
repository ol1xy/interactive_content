@extends('layouts.app')

@section('title', 'Управление постами')

@section('content')
    <div class="page-header">
        <h1>Управление постами</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Новый пост</a>
    </div>

    <div class="card" style="padding: 0; overflow-x: auto;">
        @if ($posts->isEmpty())
            <div class="empty-state">Постов пока нет. Создайте первый!</div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Статус</th>
                        <th>Время публикации</th>
                        <th>Комменты</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td>#{{ $post->id }}</td>
                            <td>
                                @if ($post->isPublished())
                                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                @else
                                    {{ $post->title }}
                                @endif
                            </td>
                            <td>
                                @if ($post->status === \App\Models\Post::STATUS_PUBLISHED)
                                    <span class="badge badge-published">Опубликован</span>
                                @elseif ($post->status === \App\Models\Post::STATUS_SCHEDULED)
                                    <span class="badge badge-scheduled">Запланирован</span>
                                @else
                                    <span class="badge badge-draft">Черновик</span>
                                @endif
                            </td>
                            <td>{{ $post->published_at?->format('d.m.Y H:i') ?? '—' }}</td>
                            <td>{{ $post->comments_count }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-secondary btn-sm">Ред.</a>

                                    @if ($post->status !== \App\Models\Post::STATUS_PUBLISHED)
                                        <form action="{{ route('admin.posts.publish', $post) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Опубликовать</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-warning btn-sm">Снять с публикации</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-form" onsubmit="return confirm('Удалить этот пост?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
