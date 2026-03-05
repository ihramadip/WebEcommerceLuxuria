<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Ecommerce') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-100">
    <div class="relative overflow-hidden min-h-screen bg-gradient-to-b from-[#03040f] via-[#120b30] to-[#050916]">
        <div class="absolute inset-0 pointer-events-none">
            <div class="blur-3xl opacity-40 w-[28rem] h-[28rem] bg-purple-600 rounded-full absolute -top-32 -left-20 mix-blend-screen"></div>
            <div class="blur-3xl opacity-30 w-[32rem] h-[32rem] bg-pink-500 rounded-full absolute top-20 right-0 mix-blend-screen"></div>
            <div class="blur-3xl opacity-20 w-[42rem] h-[42rem] bg-emerald-500 rounded-full absolute -bottom-48 left-1/4 mix-blend-screen"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/asfalt-dark.png')] opacity-10"></div>
        </div>

        <nav x-data="{ open: false, scrolled: false }" x-init="scrolled = window.scrollY > 10; window.addEventListener('scroll', () => scrolled = window.scrollY > 10)" class="fixed inset-x-0 top-0 z-40 transition-all duration-300" :class="{ 'backdrop-blur-xl bg-slate-900/70 shadow-xl shadow-slate-900/40': scrolled || open }">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="#hero" class="text-2xl font-black tracking-normal text-white">
                        LUX<span class="text-amber-400">ARIA</span>
                    </a>

                    <div class="hidden md:flex items-center space-x-10 text-sm font-semibold">
                        <a href="#new" data-scroll-link="#new" class="text-slate-300 hover:text-white transition">Rilis Baru</a>
                        <a href="{{ route('products.index') }}" class="text-slate-300 hover:text-white transition">Belanja</a>
                        <a href="#stories" data-scroll-link="#stories" class="text-slate-300 hover:text-white transition">Cerita</a>
                        <a href="#journal" data-scroll-link="#journal" class="text-slate-300 hover:text-white transition">Jurnal</a>
                    </div>

                    <div class="hidden md:flex items-center space-x-6 text-sm font-semibold">
                        <a href="{{ route('cart.index') }}" class="text-slate-200 hover:text-white transition relative">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l3-7H6.4M7 13l-1.6 8H19" />
                            </svg>
                        </a>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-slate-200 hover:text-white">Dasbor</a>
                            @else
                                <a href="{{ route('login') }}" class="text-slate-200 hover:text-white">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-semibold shadow-lg shadow-amber-500/40 hover:shadow-amber-500/70 transition">Daftar</a>
                                @endif
                            @endauth
                        @endif
                    </div>

                    <button @click="open = !open" class="md:hidden text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                            <path x-cloak x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="open" x-transition.opacity class="md:hidden bg-slate-950/95 border-t border-white/10 backdrop-blur-xl">
                <div class="px-6 py-4 space-y-3 text-sm font-semibold">
                    <a href="#new" data-scroll-link="#new" class="block text-slate-200">Rilis Baru</a>
                    <a href="{{ route('products.index') }}" class="block text-slate-200">Belanja</a>
                    <a href="#stories" data-scroll-link="#stories" class="block text-slate-200">Cerita</a>
                    <a href="#journal" data-scroll-link="#journal" class="block text-slate-200">Jurnal</a>
                    <div class="border-t border-white/5 pt-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="block text-slate-200">Dasbor</a>
                        @else
                            <a href="{{ route('login') }}" class="block text-slate-200">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="block text-slate-900 bg-gradient-to-r from-amber-400 to-pink-500 px-4 py-2 rounded-full text-center mt-2">Daftar</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <div aria-hidden="true" class="h-32"></div>

        <main class="relative z-10 pb-32 space-y-32">
            <section id="hero" data-scroll-section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center scroll-mt-28">
                <div class="space-y-8">
                    <p class="inline-flex items-center px-4 py-1 rounded-full bg-white/10 text-xs uppercase tracking-[0.2em]">Edisi 07 · Mekar Tengah Malam</p>
                    <h1 class="text-4xl sm:text-5xl xl:text-6xl font-black leading-tight tracking-tight text-white">
                        Saat malam kota bersentuhan dengan siluet kurasi.
                    </h1>
                    <p class="text-lg text-slate-300 leading-relaxed">
                        Jelajahi rilisan artisantal yang terinspirasi langit kota bercahaya, dirajut dari kain daur ulang dengan pola masa depan. Seni pakai untuk mereka yang berani, rilis terbatas setiap pekan.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('products.index') }}" class="px-7 py-3 rounded-full bg-gradient-to-r from-emerald-400 via-amber-300 to-pink-500 text-slate-900 font-semibold shadow-xl shadow-emerald-500/30 hover:translate-y-[-2px] transition transform">Belanja Koleksi</a>
                        <a href="#stories" class="px-7 py-3 rounded-full border border-white/30 text-white font-semibold hover:border-white/60 transition">Tonton Cerita</a>
                    </div>
                    <div class="grid grid-cols-3 gap-6 text-sm">
                        <div>
                            <p class="text-3xl font-bold text-white">180K+</p>
                            <p class="text-slate-400">Kolektor di seluruh dunia</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">48h</p>
                            <p class="text-slate-400">Produksi ekspres</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">63%</p>
                            <p class="text-slate-400">Netral karbon</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-pink-500 via-amber-400 to-emerald-300 blur-3xl opacity-30 animate-pulse-slow"></div>
                    <div class="relative rounded-[32px] bg-white/5 backdrop-blur-3xl border border-white/10 shadow-2xl">
                        <div class="p-6 sm:p-8 space-y-8">
                            <div class="rounded-3xl overflow-hidden ring-1 ring-white/10">
                                <img src="https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=1200&q=80" alt="Editorial" class="w-full h-[360px] object-cover">
                            </div>
                            <div class="flex items-center justify-between text-sm uppercase tracking-[0.25em] text-slate-300">
                                <span>Velvet Orbit Blazer</span>
                                <span>Drop 07</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-2xl font-semibold text-white">$289</p>
                                    <p class="text-slate-400 text-sm">Dewarna manual · Terbatas 300 pcs</p>
                                </div>
                                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/90 text-slate-900 font-semibold hover:bg-white">
                                    <span>Pesan Awal</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" /></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="new" data-scroll-section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-32">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
                    <div>
                        <p class="text-sm uppercase tracking-[0.35em] text-amber-300">Kedatangan Terbaru</p>
                        <h2 class="text-3xl sm:text-4xl font-bold text-white mt-2">Potongan yang dibentuk untuk esok hari.</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-slate-200 font-semibold inline-flex items-center gap-2">View Full Catalog <span aria-hidden="true">→</span></a>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    @foreach ([
                        ['title' => 'Spectrum Knit Set', 'price' => '$165', 'color' => 'from-[#feada6] to-[#f5efef]', 'img' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80'],
                        ['title' => 'Kyoto Satin Trench', 'price' => '$310', 'color' => 'from-[#d4fc79] to-[#96e6a1]', 'img' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=900&q=80'],
                        ['title' => 'Lumen Aero Boots', 'price' => '$240', 'color' => 'from-[#84fab0] to-[#8fd3f4]', 'img' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80'],
                    ] as $product)
                        <div class="group relative rounded-[28px] p-6 bg-white/5 border border-white/5 backdrop-blur-xl overflow-hidden">
                            <div class="absolute inset-x-6 top-6 h-32 rounded-3xl bg-gradient-to-r {{ $product['color'] }} opacity-40 blur-2xl"></div>
                            <img src="{{ $product['img'] }}" alt="{{ $product['title'] }}" class="relative rounded-2xl w-full h-64 object-cover shadow-2xl shadow-black/30 transition duration-500 group-hover:rotate-1 group-hover:scale-[1.02]">
                            <div class="relative mt-6 flex items-center justify-between">
                                <div>
                                    <p class="text-lg font-semibold text-white">{{ $product['title'] }}</p>
                                    <p class="text-slate-400">Batch terbatas dijahit khusus</p>
                                </div>
                                <span class="text-lg font-semibold text-amber-200">{{ $product['price'] }}</span>
                            </div>
                            <div class="relative mt-4 flex gap-2">
                                <a href="{{ route('products.index') }}" class="flex-1 px-4 py-2.5 rounded-full bg-white/90 text-slate-900 font-semibold text-sm hover:bg-white transition text-center">
                                    Lihat Detail
                                </a>
                                <button onclick="addToCart(1, 1, '{{ $product['title'] }}')" class="px-4 py-2.5 rounded-full bg-gradient-to-r from-amber-400 to-pink-500 text-slate-900 font-semibold text-sm hover:shadow-lg hover:shadow-amber-500/40 transition">
                                    +
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="stories" data-scroll-section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center scroll-mt-32">
                <div class="rounded-[32px] bg-gradient-to-br from-[#151b3c] via-[#1f2b5a] to-[#090b16] p-8 border border-white/10 shadow-2xl space-y-6">
                    <p class="text-sm uppercase tracking-[0.35em] text-slate-300">Semesta Terkurasi</p>
                    <h3 class="text-3xl font-bold text-white">Lemari modular dari logam daur ulang dan sutra cair.</h3>
                    <p class="text-slate-300 leading-relaxed">
                        Setiap kapsul diracik di mikro-lab Kopenhagen, Seoul, hingga Jakarta. Kami remix couture dengan material pintar untuk siluet yang mengikuti ritme harianmu.
                    </p>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="rounded-2xl border border-white/10 p-4 bg-white/5">
                            <p class="text-2xl font-semibold text-white">7</p>
                            <p class="text-slate-400">Kapsul per tahun</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 p-4 bg-white/5">
                            <p class="text-2xl font-semibold text-white">92%</p>
                            <p class="text-slate-400">Limbah berhasil dialihkan</p>
                        </div>
                    </div>
                    <a href="#journal" class="inline-flex items-center gap-2 text-amber-200 font-semibold">Baca catatan studio <span aria-hidden="true">↗</span></a>
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="rounded-[28px] bg-white/10 border border-white/5 p-6 backdrop-blur-xl space-y-4">
                        <p class="text-sm text-slate-300">Palet warna</p>
                        <h4 class="text-2xl font-semibold text-white">Sunrise Alloy</h4>
                        <p class="text-slate-300">Gradasi tembaga dengan pelapis bio-leather.</p>
                        <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=600&q=80" alt="Colorway" class="rounded-2xl w-full h-48 object-cover">
                    </div>
                    <div class="rounded-[28px] bg-white/10 border border-white/5 p-6 backdrop-blur-xl space-y-4">
                        <p class="text-sm text-slate-300">Studi tekstur</p>
                        <h4 class="text-2xl font-semibold text-white">Night Bloom</h4>
                        <p class="text-slate-300">Sutra bayangan diperkuat benang berpendar.</p>
                        <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=600&q=80" alt="Texture" class="rounded-2xl w-full h-48 object-cover">
                    </div>
                </div>
            </section>

            <section id="journal" data-scroll-section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-32">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                    <div>
                        <p class="text-sm uppercase tracking-[0.35em] text-emerald-200">Suara Komunitas</p>
                        <h2 class="text-3xl sm:text-4xl font-bold text-white mt-2">Apa kata para kurator gaya.</h2>
                    </div>
                    <div class="flex gap-3">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-white/20">←</span>
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-white/20">→</span>
                    </div>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    @foreach ([
                        ['quote' => 'Teksturnya seolah hidup di bawah lampu kota. Luxaria mendefinisi ulang busana malam.', 'name' => 'Aya Mirai', 'role' => 'Direktur Kreatif · Neo Noir'],
                        ['quote' => 'Komitmen mereka pada kerajinan sirkular terasa di tiap jahitan dan kisah.', 'name' => 'Zeke Navarro', 'role' => 'Editor Gaya · Pulse'],
                        ['quote' => 'Rasanya seperti arsitektur yang bisa dipakai. Turku selalu ditemani satu kapsul.', 'name' => 'Mara Elson', 'role' => 'Vokalis · Glass Tide'],
                    ] as $voice)
                        <figure class="rounded-[26px] border border-white/10 bg-white/5 p-6 backdrop-blur-xl space-y-5">
                            <p class="text-slate-200 leading-relaxed">“{{ $voice['quote'] }}”</p>
                            <div class="h-px bg-white/10"></div>
                            <figcaption>
                                <p class="font-semibold text-white">{{ $voice['name'] }}</p>
                                <p class="text-slate-400 text-sm">{{ $voice['role'] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>

            <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-[36px] bg-white/5 border border-white/10 p-10 md:p-12 backdrop-blur-2xl space-y-10">
                    <div class="text-center space-y-4">
                        <p class="text-sm uppercase tracking-[0.35em] text-white/70">Obsesi katalog penuh</p>
                        <h2 class="text-3xl font-bold text-white">Lihat isi katalog berdasarkan suasana, bahan, dan kota inspirasi.</h2>
                        <p class="text-slate-300 max-w-3xl mx-auto">Setiap kartu meringkas pengalaman berbeda dari katalog Luxaria. Klik <span class="font-semibold">View Full Catalog</span> untuk langsung membuka etalase lengkap sesuai vibe pilihanmu.</p>
                    </div>

                    @php
                        $catalogHighlights = [
                            ['tag' => 'Jakarta Drop', 'title' => 'Runway Kota', 'desc' => 'Siluet tajam dengan aksen lampu neon dan motif aspal basah.', 'accent' => 'from-[#fef3c7]/60 via-[#fde68a]/40 to-transparent'],
                            ['tag' => 'Seoul Lab', 'title' => 'Tekstil Pintar', 'desc' => 'Layer ringan bereaksi terhadap suhu dan ritme aktivitas.', 'accent' => 'from-[#bae6fd]/60 via-[#7dd3fc]/30 to-transparent'],
                            ['tag' => 'Copenhagen Atelier', 'title' => 'Monokrom Organik', 'desc' => 'Palet susu dan grafit dengan struktur arsitektural.', 'accent' => 'from-[#e5e7eb]/70 via-[#f3f4f6]/40 to-transparent'],
                            ['tag' => 'Bali Residency', 'title' => 'Resort Sonik', 'desc' => 'Tenun sutra-linen dengan pewarna nabati dan detail anyaman.', 'accent' => 'from-[#fbcfe8]/60 via-[#f472b6]/30 to-transparent'],
                            ['tag' => 'Future Classic', 'title' => 'Armor Leisure', 'desc' => 'Jumpsuit lapis kevlar daur ulang yang tetap ringan.', 'accent' => 'from-[#ddd6fe]/60 via-[#c4b5fd]/30 to-transparent'],
                            ['tag' => 'Midnight Circuit', 'title' => 'Cyber Luxe', 'desc' => 'Gaun cair dan boots holografik untuk panggung malam.', 'accent' => 'from-[#fed7aa]/60 via-[#fb923c]/30 to-transparent'],
                        ];
                    @endphp

                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach ($catalogHighlights as $catalog)
                            <div class="relative rounded-[28px] border border-white/10 bg-white/5 p-6 flex flex-col gap-4">
                                <div class="absolute inset-0 rounded-[28px] bg-gradient-to-br {{ $catalog['accent'] }} opacity-60 blur-2xl pointer-events-none"></div>
                                <div class="relative">
                                    <p class="text-xs uppercase tracking-[0.35em] text-white/70">{{ $catalog['tag'] }}</p>
                                    <h3 class="mt-3 text-2xl font-semibold text-white">{{ $catalog['title'] }}</h3>
                                    <p class="mt-2 text-slate-200">{{ $catalog['desc'] }}</p>
                                </div>
                                <div class="relative flex items-center gap-3">
                                    <span class="flex-1 h-px bg-white/10"></span>
                                    <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-full border border-white/30 text-white text-sm font-semibold hover:bg-white/20 transition">View Full Catalog</a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-center space-y-4">
                        <p class="text-slate-300">Masih bingung memilih? Jelajahi semuanya dan simpan favoritmu.</p>
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="{{ route('products.index') }}" class="px-6 py-3 rounded-full border border-white/30 text-white font-semibold hover:bg-white/20 transition">View Full Catalog</a>
                            <a href="{{ route('products.index') }}" class="px-6 py-3 rounded-full bg-gradient-to-r from-emerald-400 via-amber-300 to-pink-500 text-slate-900 font-semibold shadow-lg shadow-emerald-500/30">View Full Catalog</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-[36px] bg-gradient-to-r from-emerald-400/20 via-cyan-400/20 to-pink-400/20 border border-white/10 p-10 md:p-12 backdrop-blur-2xl flex flex-col lg:flex-row items-center gap-10">
                    <div class="lg:w-2/3 space-y-4">
                        <p class="text-sm uppercase tracking-[0.3em] text-white/70">Buletin</p>
                        <h3 class="text-3xl font-bold text-white">Akses awal, acara privat, dan moodboard sonik.</h3>
                        <p class="text-slate-200">Terima gelombang mingguan berisi sesi studio, playlist baru, dan rilis khusus anggota sebelum tampil di mana pun.</p>
                    </div>
                    <form class="lg:w-1/3 w-full flex flex-col sm:flex-row gap-4">
                        <input type="email" placeholder="Alamat email" class="flex-1 px-5 py-3 rounded-full bg-white/90 text-slate-900 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-400">
                        <button type="submit" class="px-6 py-3 rounded-full bg-slate-900 text-white font-semibold border border-white/20 hover:border-white">Gabung</button>
                    </form>
                </div>
            </section>
        </main>

        <footer class="relative border-t border-white/5 bg-black/40 backdrop-blur-xl">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid md:grid-cols-4 gap-8 text-sm">
                <div class="space-y-4">
                    <p class="text-2xl font-black text-white">LUX<span class="text-amber-400">ARIA</span></p>
                    <p class="text-slate-400">Studio retail masa depan yang menyeimbangkan kerajinan couture dengan sains material sadar.</p>
                </div>
                <div>
                    <p class="uppercase tracking-[0.3em] text-white/70 text-xs mb-4">JELAJAH</p>
                    <ul class="space-y-2 text-slate-300">
                        <li><a href="{{ route('products.index') }}" class="hover:text-white">Semua produk</a></li>
                        <li><a href="#new" class="hover:text-white">Rilisan terbatas</a></li>
                        <li><a href="#stories" class="hover:text-white">Editorial</a></li>
                    </ul>
                </div>
                <div>
                    <p class="uppercase tracking-[0.3em] text-white/70 text-xs mb-4">DUKUNGAN</p>
                    <ul class="space-y-2 text-slate-300">
                        <li><a href="#" class="hover:text-white">Pengiriman</a></li>
                        <li><a href="#" class="hover:text-white">Pengembalian</a></li>
                        <li><a href="#" class="hover:text-white">Panduan perawatan</a></li>
                    </ul>
                </div>
                <div>
                    <p class="uppercase tracking-[0.3em] text-white/70 text-xs mb-4">TERHUBUNG</p>
                    <ul class="space-y-2 text-slate-300">
                        <li><a href="#" class="hover:text-white">Instagram</a></li>
                        <li><a href="#" class="hover:text-white">Pinterest</a></li>
                        <li><a href="#" class="hover:text-white">Kunjungan studio</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/5 py-6">
                <p class="text-center text-xs uppercase tracking-[0.4em] text-slate-500">© {{ date('Y') }} Luxaria • Didesain untuk malam yang bercahaya</p>
            </div>
        </footer>
    </div>

    <style>
        :root {
            scroll-behavior: smooth;
            scroll-padding-top: 8rem;
        }

        @media (max-width: 640px) {
            :root { scroll-padding-top: 6rem; }
        }

        [x-cloak] { display: none !important; }
        @keyframes pulse-slow { 0%, 100% { opacity: 0.2; } 50% { opacity: 0.5; } }
        .animate-pulse-slow { animation: pulse-slow 8s ease-in-out infinite; }
    </style>

    <script>
        /*
        document.addEventListener('DOMContentLoaded', () => {
            if (!('IntersectionObserver' in window)) {
                return;
            }

            const sections = document.querySelectorAll('[data-scroll-section]');
            if (!sections.length) {
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    const id = entry.target.id;
                    const hash = id === 'hero' ? '' : `#${id}`;
                    const target = hash || window.location.pathname + window.location.search;

                    if (window.location.hash !== hash) {
                        setTimeout(() => history.replaceState(null, '', target), 50);
                    }
                });
            }, { threshold: 0.55 });

            sections.forEach((section) => observer.observe(section));
        });
        */

        // Fungsi untuk menambahkan produk ke keranjang
        async function addToCart(productVariantId, quantity = 1) {
            try {
                const response = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        product_variant_id: productVariantId,
                        quantity: quantity
                    })
                });

                if (response.ok) {
                    const result = await response.json();
                    showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
                    updateCartCount(); // Update jumlah item di ikon keranjang
                } else {
                    const error = await response.json();
                    showNotification(error.message || 'Gagal menambahkan produk ke keranjang', 'error');
                }
            } catch (error) {
                showNotification('Terjadi kesalahan saat menambahkan produk ke keranjang', 'error');
            }
        }

        // Fungsi untuk menampilkan notifikasi
        function showNotification(message, type = 'info') {
            // Hapus notifikasi sebelumnya jika ada
            const existingNotification = document.querySelector('.cart-notification');
            if (existingNotification) {
                existingNotification.remove();
            }

            const notification = document.createElement('div');
            notification.className = `cart-notification fixed top-4 right-4 px-6 py-4 rounded-lg shadow-lg z-50 max-w-sm ${
                type === 'success' ? 'bg-emerald-500/90 text-white' :
                type === 'error' ? 'bg-rose-500/90 text-white' : 'bg-amber-500/90 text-white'
            }`;
            notification.innerHTML = `
                <div class="flex items-center justify-between">
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            `;

            document.body.appendChild(notification);

            // Otomatis hapus setelah 3 detik
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 3000);
        }

        // Fungsi untuk memperbarui jumlah item di ikon keranjang
        function updateCartCount() {
            // Di sini kita bisa mengambil jumlah item dari session atau API
            // Untuk sekarang, kita hanya menambah animasi pada ikon keranjang
            const cartIcon = document.querySelector('[href="/cart"]');
            if (cartIcon) {
                cartIcon.classList.add('animate-bounce');
                setTimeout(() => {
                    cartIcon.classList.remove('animate-bounce');
                }, 500);
            }
        }
    </script>
</body>
</html>
