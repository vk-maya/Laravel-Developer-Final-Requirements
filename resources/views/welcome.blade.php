<!DOCTYPE html>
<html>

<head>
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
</head>

<body>

    <ul>
        <li>
        @if (Auth::guard('admin')->check())
            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
        @else
            <a href="{{ route('admin.login') }}">Admin Login</a>
        @endif
        </li>
        <li><a href="{{ route('customer.login') }}">Customer Login</a></li>

    </ul>

</body>

</html>
