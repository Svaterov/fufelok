@extends('layouts.app')

@section('content')
<h1>Все товары</h1>
<div class="row">
    @foreach($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card">
            <img src="{{ $product->image ?? '/images/placeholder.jpg' }}" class="card-img-top" alt="{{ $product->title }}">
            <div class="card-body">
                <h5 class="card-title">{{ $product->title }}</h5>
                <p class="card-text">{{ number_format($product->price, 0, ',', ' ') }} руб.</p>
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary">Подробнее</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection