@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <div class="page-header">
        <h1>Модерация комментариев ({{ $pendingCount }} на проверке)</h1>
    </div>

    <div class="actions" style="margin-bottom: 16px;">
        <a href="{{ route('admin.comments.index') }}" class="btn btn-sm {{ $status === null ? 'btn-primary' : 'btn-secondary' }}">Все</a>
        <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-primary' : 'btn-secondary' }}">На проверке</a>
        <a href="{{ route('admin.comments.index', ['status' => 'approved']) }}" class="btn btn-sm {{ $status === 'approved' ? 'btn-primary' : 'btn-secondary' }}">Одобренные</a>
        <a href="{{ route('admin.comments.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-primary' : 'btn-secondary' }}">Отклонённые</a>
    </div>

    @forelse ($comments as $comment)
        <div class="card">
            <div style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 8px;">
                <div>
                    <strong>{{ $comment->author_name }}</strong>
                    <span class="meta">
                        к посту «@if ($comment->post->isPublished())<a href="{{ route('posts.show', $comment->post) }}">{{ $comment->post->title }}</a>@else{{ $comment->post->title }} (скрыт)@endif»
                        · {{ $comment->created_at->format('d.m.Y H:i') }}
                    </span>
                </div>

                @if ($comment->status === \App\Models\Comment::STATUS_APPROVED)
                    <span class="badge badge-approved">Одобрен</span>
                @elseif ($comment->status === \App\Models\Comment::STATUS_REJECTED)
                    <span class="badge badge-rejected">Отклонён</span>
                @else
                    <span class="badge badge-pending">На проверке</span>
                @endif
            </div>

            <p class="post-content" style="margin: 8px 0 14px;">{{ $comment->body }}</p>

            <div class="actions">
                @if ($comment->status !== \App\Models\Comment::STATUS_APPROVED)
                    <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="inline-form">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success btn-sm">Одобрить</button>
                    </form>
                @endif

                @if ($comment->status !== \App\Models\Comment::STATUS_REJECTED)
                    <form action="{{ route('admin.comments.reject', $comment) }}" method="POST" class="inline-form">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-warning btn-sm">Отклонить</button>
                    </form>
                @endif

                <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline-form" onsubmit="return confirm('Удалить комментарий?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card empty-state">Комментариев в этой категории нет.</div>
    @endforelse
@endsection
