@extends('layouts.app')

@section('content')
    <h1>Product Details</h1>

    <div class="card d-flex flex-column align-items-center">
        <p class="mt-3">
            @if($product->image)
                <img class="card-img-top" src="{{ asset('storage/' . $product->image) }}"= alt="img" style="max-width:300px;">
            @endif
        </p>
        <div class="card-body">
            <h3 class="card-title">{{ $product->name }}</h3>
            <p class="card-text"><strong>Product ID:</strong> {{ $product->product_id }}</p>
            <p class="card-text"><strong>Price:</strong> {{ number_format($product->price, 2) }}</p>
            <p class="card-text"><strong>Stock:</strong> {{ $product->stock ?? '-' }}</p>
            <p class="card-text"><strong>Description:</strong><br>{{ $product->description ?? '-' }}</p>
            <a class="btn btn-warning" href="{{ route('products.edit', $product) }}">Edit</a>
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Back</a>
        </div>
    </div>

@endsection