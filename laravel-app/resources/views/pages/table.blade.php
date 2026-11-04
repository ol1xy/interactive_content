@extends('layouts.app')                                

@section('title', 'Все сохраненные данные')

@section('content')                                                                                                  
<div class="card">                                                                                                   
    <div class="table-header">                                                                                       
        <h2>Сохраненные заявки из JSON-файлов</h2>                                                                   
        <a href="{{ route('form.create') }}" class="btn-primary btn-sm">                                             
            + Добавить новую                                                                                         
        </a>                                                                                                         
    </div>                                                                                                           
                                                                                                                        
    @if(count($items) > 0)                                                                                           
        <table class="data-table">                                                                                   
            <thead>                                                                                                  
                <tr>                                                                                                 
                    <th>Файл</th>                                                                                    
                    <th>Дата отправки</th>                                                                           
                    <th>Имя</th>                                                                                     
                    <th>Email</th>                                                                                   
                    <th>Сообщение</th>                                                                               
                </tr>                                                                                                
            </thead>                                                                                                 
            <tbody>                                                                                                  
                @foreach($items as $item)                                                                            
                    <tr>                                                                                             
                        <td><span class="filename-badge">{{ $item['_filename'] }}</span></td>                        
                        <td>{{ $item['created_at'] ?? '—' }}</td>                                                    
                        <td><strong>{{ $item['name'] ?? '—' }}</strong></td>                                         
                        <td>                                                                                         
                            <a href="mailto:{{ $item['email'] ?? '' }}" class="table-link">                          
                                {{ $item['email'] ?? '—' }}                                                          
                            </a>                                                                                     
                        </td>                                                                                        
                        <td>{{ $item['message'] ?? '—' }}</td>                                                       
                    </tr>                                                                                            
                @endforeach                                                                                          
            </tbody>                                                                                                 
        </table>                                                                                                     
    @else                                                                                                            
        <div class="empty-state">                                                                                    
            <p>Пока нет ни одного сохраненного JSON-файла.</p>                                                       
            <p class="empty-state-link">                                                                             
                <a href="{{ route('form.create') }}" class="table-link">Отправьте первую форму</a>!                  
            </p>                                                                                                     
        </div>                                                                                                       
    @endif                                                                                                           
</div>                                                                                                               
@endsection                                 