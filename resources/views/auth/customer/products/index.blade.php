@extends('auth.customer.layouts.customer')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4 fw-bold">Products</h2>

        <!-- Search Form -->
        <form method="GET" action="{{ route('customer.products.index') }}" class="mb-4 d-flex">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                class="form-control me-2 w-25">
            <button type="submit" class="btn btn-primary">
                Search
            </button>
        </form>

        <!-- Product List -->
        <div class="row">
            @foreach ($products as $product)
                @php
                    $imagePath =
                        !empty($product->image) && file_exists(public_path($product->image))
                            ? $product->image
                            : 'images/default.png';
                @endphp
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset($imagePath) }}" alt="{{ $product->name }}" class="card-img-top"
                            style="height:200px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">{{ $product->name }}</h5>
                            <p class="card-text text-muted">{{ $product->description }}</p>
                            <p class="text-success fw-bold">${{ number_format($product->price, 2) }}</p>
                            <p class="text-muted small">Stock: {{ $product->stock }}</p>
                        </div>
                        <form method="POST" action="{{ route('customer.orders.store') }}">
                            @csrf
                            <input type="hidden" name="products[0][id]" value="{{ $product->id }}">
                            <input type="number" name="products[0][quantity]" value="1" min="1">
                            <button type="submit" class="btn btn-primary">Buy Now</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
