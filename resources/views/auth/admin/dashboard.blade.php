{{-- <!DOCTYPE html>
<html>

<style>
    ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }

    li {
        float: left;
    }

    li a {
        display: block;
        padding: 8px;
        background-color: #dddddd;
    }
</style>

<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <ul>
        <li><a href="{{ route('/') }}">Home</a></li>
        <li><a href="{{ route('products.index') }}">Product</a></li>
        <li><a href="{{ route('admin.logout') }}">Logout</a></li>
    </ul>
    <div class="container mt-5">
        <h1>Welcome, Admin!</h1>
        <p>You are logged in as <strong>{{ Auth::guard('admin')->user()->name }}</strong></p>


    </div>
</body>

</html> --}}
@extends('auth.admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <div class="card-header">Admin Dashboard</div>
        <div class="card-body">
            <h1>Welcome, {{ Auth::guard('admin')->user()->name }}</h1>
        </div>
        <div class="card-body">
            <h5>Online Customers</h5>
            <ul id="online-customers" class="list-unstyled"></ul>
        </div>
    </div>
@endsection
