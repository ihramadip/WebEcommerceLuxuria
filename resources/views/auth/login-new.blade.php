@extends('layouts.auth-layout')

@section('title', 'Masuk')

@section('content')
<div class="bg-slate-900/80 backdrop-blur-xl border border-white/10 rounded-[32px] p-8 shadow-2xl shadow-slate-900/40">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Selamat Datang Kembali</h1>
        <p class="text-slate-400">Masuk ke akun Anda untuk melanjutkan</p>
    </div>

    <!-- Session Status -->
    @if(session('status'))
        <div class="mb-4 font-medium text-sm text-green-500">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block mb-2 text-sm font-medium text-slate-300">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   class="w-full px-4 py-3 rounded-xl bg-slate-800/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                   placeholder="masukkan email Anda">
            @error('email')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-5">
            <div class="flex justify-between items-center mb-2">
                <label for="password" class="block text-sm font-medium text-slate-300">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-sm text-amber-400 hover:text-amber-300 transition" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   class="w-full px-4 py-3 rounded-xl bg-slate-800/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                   placeholder="masukkan kata sandi Anda">
            @error('password')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center mb-6">
            <input id="remember_me"
                   type="checkbox"
                   class="rounded border-slate-700 text-amber-400 focus:ring-amber-400 focus:ring-offset-slate-900 bg-slate-800 border-slate-700"
                   name="remember">
            <label for="remember_me" class="ml-2 block text-sm text-slate-300">
                Ingat saya
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full px-6 py-3.5 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-semibold shadow-lg shadow-amber-500/40 hover:shadow-amber-500/70 hover:translate-y-[-2px] transition transform">
            Masuk
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-slate-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-amber-400 font-semibold hover:text-amber-300 transition">
                Daftar di sini
            </a>
        </p>
    </div>
</div>

<div class="mt-6 text-center">
    <a href="{{ url('/') }}" class="text-sm text-slate-400 hover:text-white transition">
        ← Kembali ke beranda
    </a>
</div>
@endsection