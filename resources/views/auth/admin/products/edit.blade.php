@extends('auth.admin.layouts.admin')

@section('content')
    <div class="container">
        <h1>Edit Product</h1>
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>

            <label>Description</label>
            <textarea name="description" class="form-control">{{ $product->description }}</textarea>

            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required>

            <label>Category</label>
            <input type="text" name="category" class="form-control" value="{{ $product->category }}">

            <label>Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>

            <label>Current Image</label><br>
            <img src="{{ asset('storage/' . $product->image) }}" width="100"><br><br>

            <label>Change Image</label>
            <input type="file" name="image" class="form-control">

            <br>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
