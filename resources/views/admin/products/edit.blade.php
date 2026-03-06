@extends('layouts.app')

@section('title', 'Редактировать товар')

@section('content')
<h1 class="mb-4">Редактировать товар</h1>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Название</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">Категория</label>
        <select name="category" id="category" class="form-select">
            <option value="">Без категории</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @if(old('category', $product->category) === $cat) selected @endif>
                    {{ $cat }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Цена (руб.)</label>
        <input type="number" name="price" id="price" class="form-control" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Имя файла изображения</label>
        <input type="text" name="image" id="image" class="form-control" value="{{ old('image', $product->image) }}" placeholder="Например: aspirin.jpg">
        <div class="form-text">Картинку нужно положить в папку public/img, здесь указать только имя файла.</div>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Описание</label>
        <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Отмена</a>
</form>
@endsection
