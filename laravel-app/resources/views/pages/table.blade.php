@extends('layouts.app')

@section('title', 'Все заявки')

@section('content')
<div class="card">
    <div class="table-header">
        <h2>Заявки в базе данных</h2>
        <a href="{{ route('form.create', [], false) }}" class="btn-primary btn-sm">
            + Добавить новую
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="filter-bar">
        <a href="{{ route('data.show', [], false) }}"
           class="filter-link {{ !request()->hasAny(['urgent', 'status', 'trashed']) ? 'active' : '' }}">
            Все
        </a>
        <a href="{{ route('data.show', ['urgent' => 1], false) }}"
           class="filter-link {{ request()->boolean('urgent') ? 'active' : '' }}">
            Срочные
        </a>
        <a href="{{ route('data.show', ['status' => 'new'], false) }}"
           class="filter-link {{ request('status') === 'new' ? 'active' : '' }}">
            Новые
        </a>
        <a href="{{ route('data.show', ['status' => 'resolved'], false) }}"
           class="filter-link {{ request('status') === 'resolved' ? 'active' : '' }}">
            Решённые
        </a>
        <a href="{{ route('data.show', ['trashed' => 1], false) }}"
           class="filter-link {{ request()->boolean('trashed') ? 'active' : '' }}">
            Корзина
        </a>
    </div>

    @if($items->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Категория</th>
                    <th>Автор</th>
                    <th>Теги</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>
                            <strong>{{ $item->name }}</strong>
                            @if($item->is_urgent)
                                <span class="badge badge-urgent">Срочно</span>
                            @endif
                        </td>
                        <td>
                            @forelse($item->tags as $tag)
                                <span class="badge badge-tag">{{ $tag->name }}</span>
                            @empty
                                —
                            @endforelse
                        </td>
                        <td><span class="badge badge-status">{{ $item->status }}</span></td>
                        <td class="actions-cell">
                            @if($item->trashed())
                                <form action="{{ route('data.restore', $item->id, false) }}" method="POST" class="inline-form">
                                    @csrf
                                    <button type="submit" class="btn-secondary">Восстановить</button>
                                </form>
                            @else
                                <a href="{{ route('data.detail', $item, false) }}" class="btn-secondary">Открыть</a>
                                <a href="{{ route('data.edit', $item, false) }}" class="btn-secondary">Ред.</a>
                                <form action="{{ route('data.destroy', $item, false) }}" method="POST" class="inline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Удалить</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p>Записей пока нет.</p>
            <p class="empty-state-link">
                <a href="{{ route('form.create', [], false) }}" class="table-link">Создать первую заявку</a>
            </p>
        </div>
    @endif
</div>
@endsection
