<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin | PT Auto Prima Sukses</title>
    <link rel="icon" href="{{ asset('images/logo-aps.jpeg') }}" type="image/jpeg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans antialiased text-slate-800 flex items-center justify-center px-4 py-10">
    <main class="w-full max-w-md">
        {{ $slot }}
    </main>
</body>
</html>
