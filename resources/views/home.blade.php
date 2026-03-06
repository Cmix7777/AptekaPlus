@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="jumbotron jumbotron-fluid bg-light p-5 rounded mb-5">
    <div class="container">
        <h1 class="display-4">Аптека Плюс</h1>
        <p class="lead">Качественные лекарства по доступным ценам.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('catalog') }}" role="button">Перейти в каталог</a>
    </div>
</div>

<h2 class="mb-4">Популярные товары</h2>

<div class="row">
    @foreach($popularProducts as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($product->image)
                    <img src="{{ asset('img/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    @if($product->category)
                        <span class="badge bg-secondary mb-2">{{ $product->category }}</span>
                    @endif
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="fw-bold">{{ number_format($product->price, 2, ',', ' ') }} ₽</p>
                    <p class="card-text text-muted">{{ Str::limit($product->description, 80) }}</p>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary">Подробнее</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection