@extends('layouts.auth-layout')

@section('title', 'Verifikasi Email')

@section('content')
<div class="bg-slate-900/80 backdrop-blur-xl border border-white/10 rounded-[32px] p-8 shadow-2xl shadow-slate-900/40">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Verifikasi Email</h1>
        <p class="text-slate-400">Sebelum melanjutkan, silakan verifikasi email Anda</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-400">
            Link verifikasi baru telah dikirim ke email Anda
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                    class="px-6 py-2.5 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-semibold shadow-lg shadow-amber-500/40 hover:shadow-amber-500/70 transition">
                Kirim Ulang Link Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="ml-4 px-6 py-2.5 rounded-full border border-white/30 text-white font-semibold hover:bg-white/20 transition">
                Keluar
            </button>
        </form>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ url('/') }}" class="text-sm text-slate-400 hover:text-white transition">
            ← Kembali ke beranda
        </a>
    </div>
</div>
@endsection