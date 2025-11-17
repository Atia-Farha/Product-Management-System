@extends('layouts.app')

@section('content')
    <h1>Edit Product</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
        @csrf
        @method('PUT')
        
        <div>
            <label class="form-label">Product ID *</label>
            <input type="text" name="product_id" value="{{ old('product_id', $product->product_id) }}" class="form-control" required>
        </div>

        <div>
            <label class="form-label">Name *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
        </div>

        <div>
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="form-label">Price *</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" step="0.01" required>
        </div>

        <div>
            <label class="form-label">Stock</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control">
        </div>

        <div>
            <label class="form-label">Current Image</label><br>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" style="width:120px;">
            @endif
        </div>

        <div>
            <label class="form-label">Replace Image</label>
            <input type="file" name="image" accept="image/*" class="form-control">
            <small class="text-muted">Leave empty to keep current image.</small>
        </div>

        <button class="btn btn-success">Update</button>
        <a class="btn btn-secondary" href="{{ route('products.index') }}">Back</a>
    </form>
@endsection