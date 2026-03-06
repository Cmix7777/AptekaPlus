@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Профиль</h1>
    
    <div class="card" style="max-width: 400px;">
        <div class="card-header">
            Данные пользователя
        </div>
        <div class="card-body">
            <p><strong>Имя:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        </div>
    </div>
    
    <a href="{{ route('catalog') }}" class="btn btn-outline-secondary mt-3">Вернуться в каталог</a>
</div>
@endsection