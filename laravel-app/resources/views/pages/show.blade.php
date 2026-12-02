@extends('layouts.app')

@section('title', 'Заявка #' . $feedback->id)

@section('content')
<div class="card">
    <div class="table-header">
        <h2>Заявка #{{ $feedback->id }}</h2>
        <div class="actions-cell">
            <a href="{{ route('data.edit', $feedback, false) }}" class="btn-secondary">Редактировать</a>
            <a href="{{ route('data.show', [], false) }}" class="btn-secondary">Назад к списку</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="detail-row">
        <span class="detail-label">Категория:</span>
        {{ $feedback->category->name }}
    </div>
    <div class="detail-row">
        <span class="detail-label">Статус:</span>
        <span class="badge badge-status">{{ $feedback->status }}</span>
        @if($feedback->is_urgent)
            <span class="badge badge-urgent">Срочно</span>
        @endif
    </div>
    <div class="detail-row">
        <span class="detail-label">Автор:</span>
        {{ $feedback->name }} ({{ $feedback->email }})
    </div>
    <div class="detail-row">
        <span class="detail-label">Сообщение:</span>
        <p>{{ $feedback->message }}</p>
    </div>
    <div class="detail-row">
        <span class="detail-label">Теги:</span>
        @forelse($feedback->tags as $tag)
            <span class="badge badge-tag">{{ $tag->name }}</span>
        @empty
            <span>нет</span>
        @endforelse
    </div>
    <div class="detail-row">
        <span class="detail-label">Метаданные:</span>
        <span class="filename-badge">IP: {{ $feedback->meta['ip'] ?? '—' }}</span>
    </div>

    <div class="section-divider">
        <h3>Заметки</h3>

        @if($feedback->notes->count() > 0)
            <ul class="note-list">
                @foreach($feedback->notes as $note)
                    <li class="note-item">
                        <div>{{ $note->body }}</div>
                        <div class="note-meta">{{ $note->created_at->format('d.m.Y H:i') }}</div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="note-meta">Заметок пока нет.</p>
        @endif

        <form action="{{ route('data.notes.store', $feedback, false) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="body">Добавить заметку:</label>
                <textarea id="body" name="body" rows="2" class="form-control">{{ old('body') }}</textarea>
                @error('body')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn-primary btn-sm">Сохранить заметку</button>
        </form>
    </div>
</div>
@endsection
