<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Ecommerce') }} - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-100">
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="blur-3xl opacity-40 w-[28rem] h-[28rem] bg-purple-600 rounded-full absolute -top-32 -left-20 mix-blend-screen"></div>
            <div class="blur-3xl opacity-30 w-[32rem] h-[32rem] bg-pink-500 rounded-full absolute top-20 right-0 mix-blend-screen"></div>
            <div class="blur-3xl opacity-20 w-[42rem] h-[42rem] bg-emerald-500 rounded-full absolute -bottom-48 left-1/4 mix-blend-screen"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/asfalt-dark.png')] opacity-10"></div>
        </div>

        <div class="relative z-10 w-full max-w-md px-4">
            @yield('content')
        </div>
    </div>
</body>
</html>