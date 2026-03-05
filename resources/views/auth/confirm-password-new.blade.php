@extends('layouts.auth-layout')

@section('title', 'Konfirmasi Kata Sandi')

@section('content')
<div class="bg-slate-900/80 backdrop-blur-xl border border-white/10 rounded-[32px] p-8 shadow-2xl shadow-slate-900/40">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Konfirmasi Kata Sandi</h1>
        <p class="text-slate-400">Harap konfirmasi kata sandi Anda sebelum melanjutkan</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block mb-2 text-sm font-medium text-slate-300">Kata Sandi</label>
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

        <!-- Submit Button -->
        <button type="submit"
                class="w-full px-6 py-3.5 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-semibold shadow-lg shadow-amber-500/40 hover:shadow-amber-500/70 hover:translate-y-[-2px] transition transform">
            Konfirmasi
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ url('/') }}" class="text-sm text-slate-400 hover:text-white transition">
            ← Kembali ke beranda
        </a>
    </div>
</div>
@endsection