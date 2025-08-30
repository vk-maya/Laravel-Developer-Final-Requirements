@extends('auth.admin.layouts.admin')

@section('content')
    <div class="container">

        <h1>Products</h1>
        <div>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <!-- Left side: Add Product -->
                <div>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
                </div>

                <!-- Right side: Import Products -->
                <div>
                    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data" class="d-flex">
                        @csrf
                        <input type="file" name="file" class="" required>
                        <button type="submit" class="btn btn-primary">Import Products</button>
                    </form>
                </div>
            </div>

        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->category }}</td>
                        <td>${{ $p->price }}</td>
                        <td>{{ $p->stock }}</td>
                        <td><img src="{{ asset('storage/' . $p->image) }}" width="50"></td>
                        <td>
                            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this product?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $products->links() }}
    </div>
@endsection
