@extends('layouts.app')

@section('title', $post ? 'Редактировать пост' : 'Создать пост')

@section('content')
    <div class="page-header">
        <h1>{{ $post ? 'Редактировать пост' : 'Новый пост' }}</h1>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Назад к списку</a>
    </div>

    <div class="card">
        <form action="{{ $post ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST">
            @csrf
            @if ($post)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="title">Заголовок</label>
                <input
                    id="title"
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title', $post?->title) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="content">Текст статьи</label>
                <textarea
                    id="content"
                    name="content"
                    rows="8"
                    class="form-control"
                    required
                >{{ old('content', $post?->content) }}</textarea>
            </div>

            @php
                $currentMode = old('publish_mode', $post?->status ?? 'draft');
                $currentDate = old('published_at', $post?->published_at?->format('Y-m-d\TH:i'));
            @endphp

            <div class="form-group">
                <label for="publish_mode">Режим публикации</label>
                <select id="publish_mode" name="publish_mode" class="form-control">
                    <option value="draft" @selected($currentMode === 'draft')>Черновик (не виден читателям)</option>
                    <option value="published" @selected($currentMode === 'published')>Опубликовать сразу</option>
                    <option value="scheduled" @selected($currentMode === 'scheduled')>Запланировать по времени</option>
                </select>
            </div>

            <div class="form-group">
                <label for="published_at">Дата и время публикации (нужно для режима «Запланировать»)</label>
                <input
                    id="published_at"
                    type="datetime-local"
                    name="published_at"
                    class="form-control"
                    value="{{ $currentDate }}"
                >
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    {{ $post ? 'Сохранить изменения' : 'Создать пост' }}
                </button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
@endsection
