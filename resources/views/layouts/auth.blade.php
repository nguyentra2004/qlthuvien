<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Đăng nhập')</title>
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
    @yield('content')

    <footer class="auth-footer global">Hệ thống quản lý thư viện © 2026</footer>
</body>
</html>

