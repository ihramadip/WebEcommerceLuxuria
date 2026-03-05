@extends('layouts.auth-layout')

@section('title', 'Reset Kata Sandi')

@section('content')
<div class="bg-slate-900/80 backdrop-blur-xl border border-white/10 rounded-[32px] p-8 shadow-2xl shadow-slate-900/40">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Reset Kata Sandi</h1>
        <p class="text-slate-400">Buat kata sandi baru untuk akun Anda</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block mb-2 text-sm font-medium text-slate-300">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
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
            <label for="password" class="block mb-2 text-sm font-medium text-slate-300">Kata Sandi Baru</label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   class="w-full px-4 py-3 rounded-xl bg-slate-800/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                   placeholder="buat kata sandi baru">
            @error('password')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block mb-2 text-sm font-medium text-slate-300">Konfirmasi Kata Sandi Baru</label>
            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   class="w-full px-4 py-3 rounded-xl bg-slate-800/50 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                   placeholder="ketik ulang kata sandi baru Anda">
            @error('password_confirmation')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full px-6 py-3.5 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-semibold shadow-lg shadow-amber-500/40 hover:shadow-amber-500/70 hover:translate-y-[-2px] transition transform">
            Reset Kata Sandi
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm text-amber-400 hover:text-amber-300 transition">
            ← Kembali ke halaman masuk
        </a>
    </div>
</div>

<div class="mt-6 text-center">
    <a href="{{ url('/') }}" class="text-sm text-slate-400 hover:text-white transition">
        ← Kembali ke beranda
    </a>
</div>
@endsection