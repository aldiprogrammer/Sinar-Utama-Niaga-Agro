<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel — Sinar Utama Niaga Agro</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/admin/main.jsx'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800">
    <div id="admin-root"></div>

    @php
        $adminUser = auth()->user() ? [
            'id' => auth()->id(),
            'username' => auth()->user()->username,
            'role' => auth()->user()->role,
            'permissions' => auth()->user()->permissions ?? [],
        ] : null;
    @endphp

    <script>
        window.__ADMIN_USER__ = @json($adminUser);
    </script>
</body>
</html>
