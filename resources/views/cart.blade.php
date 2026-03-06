@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Корзина</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($cartItems->isEmpty())
        <div class="text-center py-5">
            <p class="mb-4">Корзина пуста.</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти в каталог</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($item->product->image)
                                        <img src="{{ asset('img/' . $item->product->image) }}" 
                                             width="60" height="60" 
                                             style="object-fit: cover; margin-right: 15px; border-radius: 4px;">
                                    @endif
                                    <div>
                                        <strong>{{ $item->product->name }}</strong>
                                        @if($item->product->category)
                                            <br><small class="text-muted">{{ $item->product->category }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">{{ number_format($item->product->price, 2, ',', ' ') }} ₽</td>
                            <td class="align-middle">{{ $item->quantity }}</td>
                            <td class="align-middle"><strong>{{ number_format($item->product->price * $item->quantity, 2, ',', ' ') }} ₽</strong></td>
                            <td class="align-middle">
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <td colspan="3" class="text-end"><strong>Итого:</strong></td>
                        <td colspan="2"><strong class="text-primary" style="font-size: 1.2rem;">{{ number_format($total, 2, ',', ' ') }} ₽</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="d-flex gap-2 mt-4">
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger">Очистить корзину</button>
            </form>
            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">Продолжить покупки</a>
        </div>
    @endif
</div>
@endsection