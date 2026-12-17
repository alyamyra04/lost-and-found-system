
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lost & Found System')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        nav {
            background: #2563eb;
            padding: 14px 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 30px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/users') }}">Users</a>
        <a href="{{ url('/categories') }}">Categories</a>
        <a href="{{ url('/item-reports') }}">Item Reports</a>
        <a href="{{ url('/claims') }}">Claims</a>
    </nav>

    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
