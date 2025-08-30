@extends('auth.customer.layouts.customer')

@section('content')
    <div class="container mt-5">
        <h1>Welcome, Customer!</h1>
        <p>You are logged in as <strong>{{ Auth::guard('customer')->user()->name }}</strong></p>

        <form method="POST" action="{{ route('customer.logout') }}">
            @csrf
            <button type="submit" class="btn btn-warning">Logout</button>
        </form>
    </div>
@endsection
