@extends('layouts.app')

@section('title', 'Отправить форму')

@section('content')
<div class="card card-form">
    <h2>Форма обратной связи</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('form.store', [], false) }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="category_id">Категория:</label>
            <select id="category_id" name="category_id" class="form-control">
                <option value="">-- Выберите категорию --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="name">Ваше имя:</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}">
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email адрес:</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="message">Сообщение:</label>
            <textarea id="message" name="message" rows="4" class="form-control">{{ old('message') }}</textarea>
            @error('message')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <span class="form-label">Теги:</span>
            <div class="checkbox-group">
                @foreach($tags as $tag)
                    <label class="checkbox-item">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            @checked(in_array($tag->id, old('tags', [])))>
                        {{ $tag->name }}
                    </label>
                @endforeach
            </div>
            @error('tags.*')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="checkbox-item">
                <input type="checkbox" name="is_urgent" value="1" @checked(old('is_urgent'))>
                Срочная заявка
            </label>
        </div>

        <button type="submit" class="btn-primary">
            Сохранить заявку
        </button>
    </form>
</div>
@endsection
