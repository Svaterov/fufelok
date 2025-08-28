@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1>Добро пожаловать в наш автосалон!</h1>
    <p>Широкий выбор автомобилей и мототехники</p>
    <div class="row mt-5">
        <div class="col-md-6">
            <h3>Автомобили</h3>
            <a href="{{ route('products.cars') }}" class="btn btn-primary">Смотреть все</a>
        </div>
        <div class="col-md-6">
            <h3>Мототехника</h3>
            <a href="{{ route('products.motorcycles') }}" class="btn btn-primary">Смотреть все</a>
        </div>
    </div>
</div>
@endsection