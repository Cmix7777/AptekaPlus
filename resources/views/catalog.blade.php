@extends('layouts.app')

@section('title', 'Каталог лекарств')

@section('content')
<h1 class="mb-4">Каталог лекарств</h1>

<form method="GET" action="{{ route('catalog') }}" class="row g-3 mb-4">
    <div class="col-md-4">
        <label for="category" class="form-label">Категория</label>
        <select name="category" id="category" class="form-select">
            <option value="">Все категории</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @if($currentCategory === $cat) selected @endif>
                    {{ $cat }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label for="sort" class="form-label">Сортировка</label>
        <select name="sort" id="sort" class="form-select">
            <option value="">По названию (А-Я)</option>
            <option value="price_asc" @if($currentSort === 'price_asc') selected @endif>Цена (по возрастанию)</option>
            <option value="price_desc" @if($currentSort === 'price_desc') selected @endif>Цена (по убыванию)</option>
        </select>
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">Применить</button>
        <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">Сбросить</a>
    </div>
</form>

@if($products->isEmpty())
    <p>В каталоге пока нет лекарств.</p>
@else
    <div class="row">
        @foreach($products as $product)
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
                        <p class="card-text text-muted">
                            {{ Str::limit($product->description, 100) }}
                        </p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary">Подробнее</a>
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">В корзину</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection