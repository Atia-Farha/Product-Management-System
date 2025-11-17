@extends('layouts.app')

@section('content')
    <h1>Create Product</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">Product ID *</label>
            <input type="text" name="product_id" value="{{ old('product_id') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price *</label>
            <input type="number" name="price" value="{{ old('price') }}" class="form-control" step="0.01" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" value="{{ old('stock') }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Image *</label>
            <input type="file" name="image" accept="image/*" class="form-control" required>
        </div>

        <button class="btn btn-success">Create</button>
        <a class="btn btn-secondary" href="{{ route('products.index') }}">Back</a>
    </form>
@endsection