@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card">
                @if($product->image)
                    <img src="{{ asset('img/' . $product->image) }}" class="card-img-top product-detail-image" alt="{{ $product->name }}">
                @else
                    <div class="product-detail-image d-flex align-items-center justify-content-center bg-light">
                        <span class="text-muted">Нет изображения</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-7">
            <div class="product-info">
                @if($product->category)
                    <span class="badge bg-primary mb-3">{{ $product->category }}</span>
                @endif

                <h1 class="h2 mb-3">{{ $product->name }}</h1>

                <div class="product-price mb-4">
                    <span class="h3 text-primary fw-bold">{{ number_format($product->price, 2, ',', ' ') }} ₽</span>
                </div>

                <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-4">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg">
                        Добавить в корзину
                    </button>
                </form>

                <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">
                    Вернуться в каталог
                </a>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h3 class="mb-0">О товаре</h3>
                </div>
                <div class="card-body">
                    @if($product->description)
                        <div class="product-description">
                            {{ $product->description }}
                        </div>
                    @else
                        <p class="text-muted mb-0">Описание отсутствует.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.product-detail-image {
    width: 100%;
    height: 400px;
    object-fit: contain;
    background: #f8f9fa;
    border-radius: 8px;
}
.product-price {
    padding: 15px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 8px;
}
.product-description {
    font-size: 1.1rem;
    line-height: 1.8;
}
</style>
@endsection