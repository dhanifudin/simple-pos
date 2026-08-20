<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'POS UMKM')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">
    <x-nav />
    <main class="max-w-6xl mx-auto px-4 py-6">
        <x-flash />
        @yield('content')
    </main>
</body>
</html>
