<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap or Tailwind (choose one) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Or use Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    @stack('styles')
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
        <a class="navbar-brand" href="{{ url('/admin/dashboard') }}">Admin Panel</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('/') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}">Order List</a></li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.logout') }}">
                    Logout
                </a>

            </li>
        </ul>
    </nav>

    <!-- Content -->
    <div class="container-fluid mt-4">
     
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
<script>
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ config('broadcasting.connections.pusher.key') }}',
        cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
        forceTLS: true,
        authorizer: (channel, options) => {
            return {
                authorize: (socketId, callback) => {
                    fetch('/broadcasting/auth', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({
                            socket_id: socketId,
                            channel_name: channel.name
                        })
                    }).then(r => r.json()).then(d => callback(false, d)).catch(err => callback(true,
                        err));
                }
            }
        }
    });

    const listEl = document.getElementById('online-customers'); // <ul> in your admin view

    function renderList(users) {
        if (!listEl) return;
        listEl.innerHTML = '';
        users.forEach(u => {
            const li = document.createElement('li');
            li.textContent = `${u.name} (ID: ${u.id})`;
            listEl.appendChild(li);
        });
    }

    const updatePresence = (userId, isOnline) => {
        fetch('/presence/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                user_id: userId,
                role: 'customer',
                is_online: isOnline
            })
        });
    };

    window.Echo.join('presence.customers')
        .here((users) => {
            renderList(users);
            users.forEach(u => updatePresence(u.id, true));
        })
        .joining((user) => {
            // add to UI
            if (listEl) {
                const li = document.createElement('li');
                li.id = `cust-${user.id}`;
                li.textContent = `${user.name} (ID: ${user.id})`;
                listEl.appendChild(li);
            }
            updatePresence(user.id, true);
        })
        .leaving((user) => {
            // remove from UI
            const li = document.getElementById(`cust-${user.id}`);
            if (li) li.remove();
            updatePresence(user.id, false);
        });
</script>

</html>
