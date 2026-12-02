@extends('layouts.app')

@section('title', 'Main')

@section('content')
    <div class="card">                                                                                               
        Добро пожаловать на сервер для реальных пацанов!</h1>                                                              
        <p style="margin-top: 1rem; color: #475569; line-height: 1.6;">                                              
            Мы всегда рады вашим историям.                     
        </p>                                                                                                         
        <div style="margin-top: 1.5rem;">                                                                            
            <a href="{{ route('form.create') }}" style="display: inline-block; background: #ef4444; color: white; padding: 0.6rem 1.2rem; border-radius: 6px; text-decoration: none; font-weight: 500;">                   
                Перейти к форме &rarr;                                                                               
            </a>                                                                                                     
        </div>                                                                                                       
    </div>                  
@endsection