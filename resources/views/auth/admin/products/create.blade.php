@extends('auth.admin.layouts.admin')

@section('content')
    <div class="container">
        <h1>Add Product</h1>
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>

            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>

            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>

            <label>Category</label>
            <input type="text" name="category" class="form-control">

            <label>Stock</label>
            <input type="number" name="stock" class="form-control" required>

            <label>Image</label>
            <input type="file" name="image" class="form-control">

            <br>
            <button type="submit" class="btn btn-success">Save</button>
        </form>
    </div>
@endsection
