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

    <form action="{{ route('form.store') }}" method="POST">
        @csrf 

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

            <textarea id="message" name="message" rows="4" class="form-control">
                {{ old('message') }}
            </textarea>      

            @error('message')                                                                                        
                <div class="form-error">{{ $message }}</div>                                                         
            @enderror                                                                                                
        </div>
        
        <button type="submit" class="btn-primary">
            Сохранить данные
        </button>
    </form>
</div>
@endsection

