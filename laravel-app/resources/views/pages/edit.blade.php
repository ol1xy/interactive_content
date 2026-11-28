@extends('layouts.app')

@section('title', 'Редактировать заявку #' . $feedback->id)

@section('content')
<div class="card card-form">
    <h2>Редактировать заявку #{{ $feedback->id }}</h2>

    <form action="{{ route('data.update', $feedback, false) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label" for="category_id">Категория:</label>
            <select id="category_id" name="category_id" class="form-control">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $feedback->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="status">Статус:</label>
            <select id="status" name="status" class="form-control">
                @foreach(['new' => 'Новая', 'in_progress' => 'В работе', 'resolved' => 'Решена'] as $val => $label)
                    <option value="{{ $val }}" @selected(old('status', $feedback->status) === $val)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="name">Имя:</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $feedback->name) }}">
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email:</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email', $feedback->email) }}">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="message">Сообщение:</label>
            <textarea id="message" name="message" rows="4" class="form-control">{{ old('message', $feedback->message) }}</textarea>
            @error('message')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <span class="form-label">Теги:</span>
            @php($selectedTags = old('tags', $feedback->tags->pluck('id')->all()))
            <div class="checkbox-group">
                @foreach($tags as $tag)
                    <label class="checkbox-item">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            @checked(in_array($tag->id, $selectedTags))>
                        {{ $tag->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-group">
            <label class="checkbox-item">
                <input type="checkbox" name="is_urgent" value="1"
                    @checked(old('is_urgent', $feedback->is_urgent))>
                Срочная заявка
            </label>
        </div>

        <div class="actions-cell">
            <button type="submit" class="btn-primary">Сохранить изменения</button>
            <a href="{{ route('data.detail', $feedback, false) }}" class="btn-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection
