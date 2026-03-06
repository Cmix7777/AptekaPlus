@extends('layouts.app')

@section('title', 'Админка — Товары')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Управление товарами</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Добавить товар</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($products->isEmpty())
    <p>Товаров пока нет.</p>
@else
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Изображение</th>
                    <th class="text-end">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category ?? '—' }}</td>
                        <td>{{ number_format($product->price, 2, ',', ' ') }} ₽</td>
                        <td>{{ $product->image ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-secondary btn-sm">Редактировать</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить товар?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
