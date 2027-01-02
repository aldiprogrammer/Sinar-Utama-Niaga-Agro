<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sinar Utama Niaga Agro - penyedia solusi lengkap obat-obatan pertanian, pupuk, dan perlindungan tanaman untuk sawit, cabai, tomat, padi, dan komoditas lainnya.">
    <title>Sinar Utama Niaga Agro — Solusi Perlindungan Tanaman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-800">
    {{-- Header --}}
    <header id="site-header" class="sticky top-0 z-50 border-b border-brand-100/80 bg-white/90 backdrop-blur-md transition-shadow">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
            <a href="#home" class="flex shrink-0 items-center" aria-label="Sinar Utama Niaga Agro - Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sinar Utama Niaga Agro" class="h-12 w-auto object-contain sm:h-14">
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                <a href="#home" class="rounded-full px-4 py-2 text-sm font-semibold text-brand-800 transition hover:bg-brand-50">Home</a>
                <a href="#about" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-800">About</a>
                <a href="#produk" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-800">Produk</a>
                <a href="#galeri" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-800">Galeri</a>
                <a href="#kontak" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-800">Kontak</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="#kontak" class="hidden items-center gap-2 rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-brand-700/20 transition hover:bg-brand-800 sm:inline-flex">
                    Konsultasi Gratis
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/>
                    </svg>
                </a>

                <button id="mobile-menu-button" type="button" class="inline-flex size-11 items-center justify-center rounded-xl border border-brand-100 text-brand-800 transition hover:bg-brand-50 lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka menu navigasi">
                    <svg data-icon="open" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-6" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg data-icon="close" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="hidden size-6" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden border-t border-brand-100 bg-white px-4 pb-6 pt-3 lg:hidden">
            <nav class="flex flex-col gap-1" aria-label="Navigasi mobile">
                <a href="#home" class="rounded-xl px-4 py-3 text-sm font-semibold text-brand-900 transition hover:bg-brand-50">Home</a>
                <a href="#about" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-900">About</a>
                <a href="#produk" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-900">Produk</a>
                <a href="#galeri" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-900">Galeri</a>
                <a href="#kontak" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-900">Kontak</a>
                <a href="#kontak" class="mt-3 inline-flex items-center justify-center rounded-xl bg-brand-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-800">Konsultasi Gratis</a>
            </nav>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section id="home" class="relative isolate overflow-hidden bg-brand-950 text-white">
            {{-- Slide gambar tanaman --}}
            <div class="absolute inset-0" aria-hidden="true">
                @php
                    $heroSlides = [
                        ['image' => 'images/hero-sawit.jpg', 'alt' => 'Perkebunan kelapa sawit', 'label' => 'Perkebunan Sawit'],
                        ['image' => 'images/hero-cabai.jpg', 'alt' => 'Kebun cabai merah', 'label' => 'Kebun Cabai'],
                        ['image' => 'images/hero-padi.jpg', 'alt' => 'Sawah padi menghijau', 'label' => 'Sawah Padi'],
                    ];
                @endphp

                @foreach ($heroSlides as $index => $slide)
                    <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-1000 ease-out {{ $index === 0 ? 'is-active opacity-100' : '' }}" data-slide="{{ $index }}">
                        <img src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}" class="size-full object-cover" @if ($index > 0) loading="lazy" @endif>
                        <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-950/75 to-brand-900/25"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/10 to-brand-950/40"></div>
                    </div>
                @endforeach
            </div>

            <div class="relative z-10 mx-auto flex min-h-[720px] max-w-7xl flex-col justify-center px-4 py-20 sm:px-6 lg:min-h-[780px] lg:px-8">
                <div class="max-w-3xl">
                    {{-- <span class="inline-flex items-center gap-2 rounded-full border border-brand-400/30 bg-brand-400/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-brand-200 backdrop-blur">
                        <span class="size-1.5 rounded-full bg-sun-400"></span>
                        Mitra Tani Terpercaya Sejak 2014
                    </span> --}}

                    <h1 class="mt-6 text-4xl font-bold leading-[1.1] tracking-tight drop-shadow-lg sm:text-5xl lg:text-6xl">
                        Jaga Panen Anda,
                        <span class="block bg-gradient-to-r from-sun-300 to-brand-300 bg-clip-text text-transparent">Dari Hama dan Penyakit Tanaman</span>
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-relaxed text-brand-100 sm:text-lg">
                        Sinar Utama Niaga Agro menyediakan obat-obatan pertanian, fungisida, insektisida, herbisida, serta pupuk berkualitas untuk sawit, cabai, tomat, padi, dan berbagai komoditas lainnya.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="#produk" class="inline-flex items-center justify-center gap-2 rounded-full bg-sun-400 px-7 py-3.5 text-sm font-bold text-brand-950 shadow-xl shadow-sun-400/20 transition hover:bg-sun-300">
                            Lihat Produk
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                        <a href="#kontak" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/30 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:border-white/50 hover:bg-white/20">
                            Konsultasi dengan Ahli
                        </a>
                    </div>

                    <dl class="mt-12 grid max-w-lg grid-cols-3 gap-6 border-t border-white/15 pt-8">
                        <div>
                            <dt class="text-3xl font-bold text-white">10+</dt>
                            <dd class="mt-1 text-xs font-medium uppercase tracking-wider text-brand-200">Tahun Pengalaman</dd>
                        </div>
                        <div>
                            <dt class="text-3xl font-bold text-white">50+</dt>
                            <dd class="mt-1 text-xs font-medium uppercase tracking-wider text-brand-200">Produk Unggulan</dd>
                        </div>
                        <div>
                            <dt class="text-3xl font-bold text-white">2.500+</dt>
                            <dd class="mt-1 text-xs font-medium uppercase tracking-wider text-brand-200">Petani Terlayani</dd>
                        </div>
                    </dl>
                </div>

                {{-- Kontrol slider --}}
                <div class="mt-12 flex items-center justify-between gap-4 border-t border-white/15 pt-6">
                    <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Pilih slide">
                        
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" id="hero-prev" class="inline-flex size-11 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:border-white/50 hover:bg-white/20" aria-label="Slide sebelumnya">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.832 10l3.938 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                        <button type="button" id="hero-next" class="inline-flex size-11 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition hover:border-white/50 hover:bg-white/20" aria-label="Slide berikutnya">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Komoditas --}}
            <div class="relative z-10 border-t border-white/10 bg-brand-950/80 py-5 backdrop-blur">
                <p class="mb-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-brand-300">Dipercaya untuk berbagai komoditas</p>
                <div class="relative overflow-hidden">
                    <div class="flex w-max animate-marquee items-center gap-10 pr-10 text-base font-semibold text-brand-100/80 sm:text-lg">
                        @foreach (['Sawit', 'Cabai', 'Tomat', 'Padi', 'Jagung', 'Karet', 'Kakao', 'Bawang Merah', 'Kentang', 'Semangka'] as $komoditas)
                            <span class="flex items-center gap-10 whitespace-nowrap">
                                {{ $komoditas }}
                                <span class="size-1.5 rounded-full bg-sun-400/70"></span>
                            </span>
                        @endforeach
                        @foreach (['Sawit', 'Cabai', 'Tomat', 'Padi', 'Jagung', 'Karet', 'Kakao', 'Bawang Merah', 'Kentang', 'Semangka'] as $komoditas)
                            <span class="flex items-center gap-10 whitespace-nowrap">
                                {{ $komoditas }}
                                <span class="size-1.5 rounded-full bg-sun-400/70"></span>
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- About --}}
        <section id="about" class="scroll-mt-20 bg-white py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div class="relative">
                    <div class="overflow-hidden rounded-[2rem] border border-brand-100 bg-brand-50 shadow-xl shadow-brand-900/5">
                        <img src="{{ asset('images/abaout.webp') }}" alt="Tim Sinar Utama Niaga Agro di lahan pertanian" class="h-80 w-full object-cover sm:h-[26rem]">
                    </div>
                    <div class="absolute -bottom-6 left-6 right-6 rounded-2xl bg-brand-800 p-5 text-white shadow-2xl shadow-brand-900/20 sm:right-auto sm:w-72">
                        <p class="text-4xl font-bold text-sun-300">10+</p>
                        <p class="mt-1 text-sm font-medium text-brand-100">Tahun mendampingi petani meningkatkan hasil panen</p>
                    </div>
                </div>

                <div class="pt-8 lg:pt-0">
                    <span class="inline-flex items-center rounded-full bg-brand-50 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-brand-700">About Kami</span>
                    <h2 class="mt-5 text-3xl font-bold leading-tight tracking-tight text-brand-950 sm:text-4xl">
                        Solusi Terpercaya untuk Pertanian yang Lebih Produktif
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-slate-600">
                        Sinar Utama Niaga Agro hadir sebagai mitra petani dan pelaku usaha pertanian dalam menyediakan sarana produksi berkualitas, mulai dari obat-obatan tanaman hingga pupuk. Kami percaya bahwa panen yang melimpah berawal dari perlindungan tanaman yang tepat.
                    </p>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        Bersama tim agronomis kami, setiap produk dipilih dengan teliti dan didukung rekomendasi penggunaan yang sesuai dengan jenis tanaman serta kondisi lahan Anda.
                    </p>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        @php
                            $keunggulan = [
                                ['title' => 'Produk Berkualitas', 'desc' => 'Semua produk original dan telah teruji di lapangan.', 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                                ['title' => 'Konsultasi Ahli', 'desc' => 'Didampingi agronomis berpengalaman secara gratis.', 'icon' => 'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z'],
                                ['title' => 'Pengiriman Cepat', 'desc' => 'Stok tersedia dan pengiriman menjangkau seluruh wilayah.', 'icon' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
                                ['title' => 'Harga Kompetitif', 'desc' => 'Penawaran terbaik untuk kebutuhan usaha tani Anda.', 'icon' => 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                            ];
                        @endphp

                        @foreach ($keunggulan as $item)
                            <div class="flex gap-4 rounded-2xl border border-brand-100 bg-brand-50/50 p-4 transition hover:border-brand-200 hover:bg-brand-50">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-600 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true">
                                        <path d="{{ $item['icon'] }}"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-brand-950">{{ $item['title'] }}</h3>
                                    <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Produk --}}
        <section id="produk" class="scroll-mt-20 bg-brand-50/60 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center rounded-full bg-white px-4 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-brand-700 shadow-sm">Produk Unggulan</span>
                    <h2 class="mt-5 text-3xl font-bold tracking-tight text-brand-950 sm:text-4xl">Lindungi Tanaman Anda dengan Produk Terbaik</h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">Pilihan obat-obatan pertanian dan pupuk yang diformulasikan untuk menjaga kesehatan tanaman serta meningkatkan hasil panen.</p>
                </div>

                @php
                    $productCategories = ['Semua', 'Herbisida', 'Insektisida', 'Moluskisida', 'Pupuk', 'Fungisida'];

                    $products = [
                        [
                            'name' => 'Rexroot 480 SL',
                            'category' => 'Herbisida',
                            'unit' => '1 L / 5 L / 20 L',
                            'image' => 'images/herbisida/1.png',
                            'description' => 'Herbisida sistemik dengan bahan aktif Isopropilamina Glifosat 480 g/L untuk mengendalikan gulma berdaun lebar, rumput, dan teki.',
                            'crops' => ['Sawit', 'Karet', 'Padi'],
                        ],
                        [
                            'name' => 'Rexxone 276 SL',
                            'category' => 'Herbisida',
                            'unit' => '1 L / 5 L / 20 L',
                            'image' => 'images/herbisida/2.png',
                            'description' => 'Herbisida kontak dengan bahan aktif Parakuat Diklorida 276 g/L untuk membasmi gulma secara cepat pada lahan pertanian.',
                            'crops' => ['Sawit', 'Padi', 'Jagung'],
                        ],
                        [
                            'name' => 'Rexlon 670 EC',
                            'category' => 'Herbisida',
                            'unit' => '100 ml / 1 L / 20 L',
                            'image' => 'images/herbisida/3.png',
                            'description' => 'Herbisida sistemik dengan Triclopyr Butoxy Ethyl Ester 670 g/L untuk mengendalikan gulma berdaun lebar pada perkebunan.',
                            'crops' => ['Sawit', 'Karet'],
                        ],
                        [
                            'name' => 'Metarex 20 WG',
                            'category' => 'Herbisida',
                            'unit' => '5 g / 250 g',
                            'image' => 'images/herbisida/4.png',
                            'description' => 'Herbisida dengan Metil Metsulfuron 20% untuk mengendalikan gulma berdaun lebar pada tanaman padi.',
                            'crops' => ['Padi'],
                        ],
                        [
                            'name' => 'Rexmino 865 SL',
                            'category' => 'Herbisida',
                            'unit' => '200 ml / 400 ml / 1 L / 20 L',
                            'image' => 'images/herbisida/5.png',
                            'description' => 'Herbisida sistemik dengan 2,4-Dimetil Amina 865 g/L untuk mengendalikan gulma berdaun lebar secara efektif.',
                            'crops' => ['Padi', 'Sawit', 'Jagung'],
                        ],
                        [
                            'name' => 'Rexron 80 WP',
                            'category' => 'Herbisida',
                            'unit' => '200 g / 500 g / 25 kg',
                            'image' => 'images/herbisida/6.png',
                            'description' => 'Herbisida dengan bahan aktif Diuron 80% untuk pengendalian gulma pra-tumbuh dan purna-tumbuh pada perkebunan.',
                            'crops' => ['Sawit', 'Karet', 'Nanas'],
                        ],
                        [
                            'name' => 'Rexroot 486 SL',
                            'category' => 'Herbisida',
                            'unit' => '1 L / 5 L / 20 L',
                            'image' => 'images/herbisida/7.png',
                            'description' => 'Herbisida sistemik dengan Isopropilamina Glifosat 486 g/L untuk membasmi gulma hingga ke akar.',
                            'crops' => ['Sawit', 'Karet', 'Jagung'],
                        ],
                        [
                            'name' => 'Eksa Up 485 SL',
                            'category' => 'Herbisida',
                            'unit' => '1 L / 5 L / 20 L',
                            'image' => 'images/herbisida/8.png',
                            'description' => 'Herbisida sistemik dengan Iso Propilamina Glifosat 485 g/L untuk mengendalikan berbagai jenis gulma.',
                            'crops' => ['Sawit', 'Karet', 'Padi'],
                        ],
                        [
                            'name' => 'Rexatrin 500 SC',
                            'category' => 'Herbisida',
                            'unit' => '1 L / 5 L / 20 L',
                            'image' => 'images/herbisida/9.png',
                            'description' => 'Herbisida dengan bahan aktif Ametrin 500 g/L untuk mengendalikan gulma pada tanaman pangan dan perkebunan.',
                            'crops' => ['Sawit', 'Jagung', 'Padi'],
                        ],
                        [
                            'name' => 'Eksamin 865 SL',
                            'category' => 'Herbisida',
                            'unit' => '100 ml / 500 ml',
                            'image' => 'images/herbisida/10.png',
                            'description' => 'Herbisida sistemik purna tumbuh dengan 2,4-Dimetil Amina 865 g/L untuk gulma berdaun lebar.',
                            'crops' => ['Padi', 'Jagung', 'Sawit'],
                        ],
                        [
                            'name' => 'Rexdan 3 GR',
                            'category' => 'Insektisida',
                            'unit' => '1 kg / 2 kg / 25 kg',
                            'image' => 'images/insektisida/1.png',
                            'description' => 'Insektisida granular dengan Karbofuran 3% untuk mengendalikan hama serangga pada tanah dan tanaman.',
                            'crops' => ['Padi', 'Sawit', 'Tebu'],
                        ],
                        [
                            'name' => 'Rexpronil 50 SC',
                            'category' => 'Insektisida',
                            'unit' => '100 ml / 500 ml',
                            'image' => 'images/insektisida/2.png',
                            'description' => 'Insektisida dengan bahan aktif Fipronil 50 g/L untuk mengendalikan hama serangga seperti wereng dan thrips.',
                            'crops' => ['Padi', 'Cabai', 'Tomat'],
                        ],
                        [
                            'name' => 'Rexphate 75 SP',
                            'category' => 'Insektisida',
                            'unit' => '100 g / 200 g',
                            'image' => 'images/insektisida/3.png',
                            'description' => 'Insektisida dengan Asefat 75% untuk mengendalikan ulat, kutu, dan hama penghisap pada tanaman.',
                            'crops' => ['Cabai', 'Tomat', 'Sawit'],
                        ],
                        [
                            'name' => 'Emmarex 50 EC',
                            'category' => 'Insektisida',
                            'unit' => '100 ml / 250 ml / 500 ml',
                            'image' => 'images/insektisida/4.png',
                            'description' => 'Insektisida dengan Emamektin Benzoat 50 g/L untuk mengendalikan ulat daun dan ulat buah.',
                            'crops' => ['Cabai', 'Tomat', 'Sawit'],
                        ],
                        [
                            'name' => 'Eksakeong 45 WP',
                            'category' => 'Moluskisida',
                            'unit' => '100 g / 400 g',
                            'image' => 'images/moluskisida/1.png',
                            'description' => 'Moluskisida dengan Niklosamid 45% untuk membasmi keong mas dan siput pengganggu pada tanaman padi.',
                            'crops' => ['Padi', 'Sayuran Air'],
                        ],
                        [
                            'name' => 'Eksazeb 80 WP',
                            'category' => 'Fungisida',
                            'unit' => '400 g / 800 g',
                            'image' => 'images/fungisida/1.png',
                            'description' => 'Fungisida protektan dengan Mancozeb 80% untuk mencegah dan mengendalikan penyakit jamur pada tanaman.',
                            'crops' => ['Cabai', 'Tomat', 'Sawit'],
                        ],
                        [
                            'name' => 'Rex Grow Urea N 46%',
                            'category' => 'Pupuk',
                            'unit' => '50 kg',
                            'image' => 'images/pupuk/1.jpg',
                            'description' => 'Pupuk tunggal nitrogen dengan kandungan Urea N 46% untuk mendukung pertumbuhan vegetatif tanaman.',
                            'crops' => ['Padi', 'Sawit', 'Jagung'],
                        ],
                        [
                            'name' => 'Rex Grow TSP P 46%',
                            'category' => 'Pupuk',
                            'unit' => '50 kg',
                            'image' => 'images/pupuk/2.jpg',
                            'description' => 'Pupuk tunggal fosfor dengan kandungan TSP P 46% untuk merangsang pertumbuhan akar dan pembungaan.',
                            'crops' => ['Sawit', 'Padi', 'Hortikultura'],
                        ],
                        [
                            'name' => 'Rex Grow Rock Phosphate P 28%',
                            'category' => 'Pupuk',
                            'unit' => '50 kg',
                            'image' => 'images/pupuk/3.jpg',
                            'description' => 'Pupuk fosfat alami dengan kandungan Rock Phosphate P 28% untuk memperbaiki kesuburan tanah.',
                            'crops' => ['Sawit', 'Karet', 'Padi'],
                        ],
                        [
                            'name' => 'Rex Grow NPK 16.16.16 + TE',
                            'category' => 'Pupuk',
                            'unit' => '50 kg',
                            'image' => 'images/pupuk/4.jpg',
                            'description' => 'Pupuk majemuk dengan kandungan NPK 16.16.16 + TE yang seimbang untuk pertumbuhan optimal.',
                            'crops' => ['Sawit', 'Padi', 'Hortikultura'],
                        ],
                        [
                            'name' => 'Rex Grow NPK 15.15.15',
                            'category' => 'Pupuk',
                            'unit' => '50 kg',
                            'image' => 'images/pupuk/5.jpg',
                            'description' => 'Pupuk majemuk NPK 15.15.15 untuk memenuhi kebutuhan unsur hara makro tanaman secara berimbang.',
                            'crops' => ['Padi', 'Jagung', 'Sawit'],
                        ],
                        [
                            'name' => 'Rex Grow NPK 12.12.17 + 2',
                            'category' => 'Pupuk',
                            'unit' => '50 kg',
                            'image' => 'images/pupuk/6.jpg',
                            'description' => 'Pupuk majemuk NPK 12.12.17 + 2 untuk mendukung pembentukan buah dan meningkatkan hasil panen.',
                            'crops' => ['Cabai', 'Tomat', 'Sawit'],
                        ],
                        [
                            'name' => 'Rex Grow KCL/MOP K2O 60%',
                            'category' => 'Pupuk',
                            'unit' => '50 kg',
                            'image' => 'images/pupuk/7.jpg',
                            'description' => 'Pupuk kalium dengan kandungan KCL/MOP K2O 60% untuk memperkuat tanaman dan meningkatkan kualitas buah.',
                            'crops' => ['Sawit', 'Padi', 'Hortikultura'],
                        ],
                    ];
                @endphp

                {{-- Filter kategori produk --}}
                <div class="mt-10 flex flex-wrap items-center justify-center gap-2.5" role="tablist" aria-label="Filter kategori produk">
                    @foreach ($productCategories as $category)
                        <button
                            type="button"
                            class="product-filter rounded-full border px-5 py-2.5 text-sm font-semibold transition {{ $loop->first ? 'border-brand-700 bg-brand-700 text-white shadow-lg shadow-brand-700/20' : 'border-brand-200 bg-white text-brand-800 hover:border-brand-400 hover:bg-brand-50' }}"
                            data-category-filter="{{ $category }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </div>

                <p id="product-count" class="mt-5 text-center text-sm font-medium text-slate-500">Menampilkan {{ count($products) }} produk</p>

                <div id="product-grid" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <article class="product-card group relative flex flex-col overflow-hidden rounded-[1.75rem] border border-brand-100/80 bg-white shadow-[0_2px_18px_-6px_rgba(5,46,21,0.10)] transition-all duration-300 hover:-translate-y-1.5 hover:border-brand-300 hover:shadow-[0_24px_48px_-16px_rgba(5,46,21,0.22)]" data-category="{{ $product['category'] }}">
                            <div class="relative overflow-hidden bg-gradient-to-br from-brand-50 via-white to-brand-100/70">
                                <div class="pointer-events-none absolute -right-10 -top-10 size-36 rounded-full bg-brand-200/50 blur-2xl transition duration-500 group-hover:bg-sun-200/60"></div>
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white/70 to-transparent"></div>

                                <img src="{{ asset($product['image']) }}" alt="Foto produk {{ $product['name'] }}" class="relative z-10 h-60 w-full object-contain p-4 transition duration-500 ease-out group-hover:scale-[1.06]" loading="lazy">

                                <span class="absolute left-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-brand-700 to-brand-600 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg shadow-brand-900/15">
                                    <span class="size-1.5 rounded-full bg-sun-300"></span>
                                    {{ $product['category'] }}
                                </span>

                                <span class="absolute bottom-3 right-4 z-20 rounded-full border border-brand-100 bg-white/90 px-3 py-1 text-[11px] font-semibold text-brand-800 shadow-sm backdrop-blur">
                                    {{ $product['unit'] }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col border-t border-brand-100/70 p-5 sm:p-6">
                                <h3 class="text-base font-bold leading-snug tracking-tight text-brand-950 transition-colors group-hover:text-brand-700 sm:text-lg">{{ $product['name'] }}</h3>

                                <p class="mt-2.5 line-clamp-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $product['description'] }}</p>

                                <div class="mt-5 border-t border-dashed border-brand-100 pt-4">
                                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-brand-600">Untuk Komoditas</p>
                                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                                        @foreach ($product['crops'] as $crop)
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-200/80 bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-800 transition group-hover:border-brand-300 group-hover:bg-brand-100/70">
                                                <span class="size-1.5 rounded-full bg-brand-500"></span>
                                                {{ $crop }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <a href="#kontak" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-brand-700 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-brand-600/25 transition-all duration-300 hover:from-brand-700 hover:to-brand-800 hover:shadow-brand-800/30 active:scale-[0.98]">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                                        <path d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
                                    </svg>
                                    Konsultasi Produk
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Galeri --}}
        <section id="galeri" class="scroll-mt-20 bg-white py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center rounded-full bg-brand-50 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-brand-700">Galeri</span>
                    <h2 class="mt-5 text-3xl font-bold tracking-tight text-brand-950 sm:text-4xl">Galeri Kegiatan &amp; Lahan</h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">Dokumentasi kegiatan kami bersama petani serta hasil penerapan produk di lapangan.</p>
                </div>

                @php
                    $gallery = [
                        ['title' => 'Pendampingan Petani Sawit', 'caption' => 'Kunjungan lapangan di perkebunan sawit rakyat.', 'image' => 'images/galeri/petani-lahan.jpg'],
                        ['title' => 'Panen Cabai Melimpah', 'caption' => 'Hasil penerapan program perlindungan tanaman cabai.', 'image' => 'images/galeri/panen-cabai.jpg'],
                        ['title' => 'Demo Aplikasi Produk', 'caption' => 'Uji coba produk bersama kelompok tani.', 'image' => 'images/galeri/petani-bali.jpg'],
                        ['title' => 'Lahan Padi Sehat', 'caption' => 'Pengendalian hama dan pemupukan berimbang pada padi.', 'image' => 'images/galeri/sawah-padi.jpg'],
                        ['title' => 'Kebun Tomat Produktif', 'caption' => 'Tanaman tomat bebas penyakit berkat perawatan rutin.', 'image' => 'images/galeri/panen-tomat.jpg'],
                        ['title' => 'Gudang &amp; Distribusi', 'caption' => 'Stok produk siap kirim ke seluruh wilayah.', 'image' => 'images/galeri/petani-cemoro.jpg'],
                    ];
                @endphp

                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($gallery as $item)
                        <figure class="group relative overflow-hidden rounded-[1.75rem] border border-brand-100/80 bg-brand-950 shadow-[0_2px_18px_-6px_rgba(5,46,21,0.12)] transition-all duration-300 hover:-translate-y-1.5 hover:border-brand-300 hover:shadow-[0_24px_48px_-16px_rgba(5,46,21,0.28)]">
                            <div class="relative aspect-[4/3] overflow-hidden">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="size-full object-cover transition duration-700 ease-out group-hover:scale-110" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/55 to-brand-950/5 transition duration-500 group-hover:from-brand-950 group-hover:via-brand-950/70"></div>
                            </div>

                            <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/15 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-white backdrop-blur-md">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-3.5" aria-hidden="true">
                                    <path d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                </svg>
                                Galeri {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <a href="{{ asset($item['image']) }}" target="_blank" rel="noopener noreferrer" class="absolute right-4 top-4 inline-flex size-10 translate-y-1 items-center justify-center rounded-full border border-white/25 bg-white/15 text-white opacity-0 backdrop-blur-md transition duration-300 hover:bg-sun-400 hover:text-brand-950 group-hover:translate-y-0 group-hover:opacity-100" aria-label="Lihat foto {{ $item['title'] }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                                    <path d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                </svg>
                            </a>

                            <figcaption class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-6">
                                <p class="text-base font-bold leading-snug sm:text-lg">{{ $item['title'] }}</p>
                                <p class="mt-1 max-h-0 overflow-hidden text-sm leading-relaxed text-brand-100/90 opacity-0 transition-all duration-300 group-hover:mt-2 group-hover:max-h-16 group-hover:opacity-100">{{ $item['caption'] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="bg-white pb-20 sm:pb-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-brand-800 to-brand-600 px-6 py-12 text-white shadow-2xl shadow-brand-900/20 sm:px-12 sm:py-14">
                    <div class="pointer-events-none absolute -right-16 -top-16 size-64 rounded-full bg-sun-400/20 blur-3xl"></div>
                    <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                        <div class="max-w-2xl">
                            <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Butuh Rekomendasi Produk untuk Tanaman Anda?</h2>
                            <p class="mt-3 text-base leading-relaxed text-brand-100">Ceritakan kondisi lahan dan gejala pada tanaman Anda. Tim kami siap memberikan konsultasi serta rekomendasi penanganan yang tepat.</p>
                        </div>
                        <a href="#kontak" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-sun-400 px-7 py-3.5 text-sm font-bold text-brand-950 shadow-xl shadow-black/10 transition hover:bg-sun-300">
                            Hubungi Kami Sekarang
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Kontak --}}
        <section id="kontak" class="scroll-mt-20 bg-brand-50/60 py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-5 lg:px-8">
                <div class="lg:col-span-2">
                    <span class="inline-flex items-center rounded-full bg-white px-4 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-brand-700 shadow-sm">Kontak</span>
                    <h2 class="mt-5 text-3xl font-bold tracking-tight text-brand-950 sm:text-4xl">Mari Terhubung dengan Kami</h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">Silakan hubungi kami untuk konsultasi produk, pemesanan, maupun kerja sama distribusi.</p>

                    <div class="mt-8 space-y-4">
                        @php
                            $contacts = [
                                ['label' => 'Alamat', 'value' => 'Tj. Sari, Kota Medan, Sumatera Utara', 'icon' => 'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z'],
                                ['label' => 'Telepon / WhatsApp', 'value' => '+62 812-3456-7890', 'icon' => 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z'],
                                ['label' => 'Email', 'value' => 'sunargo.medan@gmail.com', 'icon' => 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75'],
                                ['label' => 'Jam Operasional', 'value' => 'Senin - Sabtu, 08.00 - 17.00 WIB', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                            ];
                        @endphp

                        @foreach ($contacts as $contact)
                            <div class="flex items-start gap-4 rounded-2xl border border-brand-100 bg-white p-4 shadow-sm">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true">
                                        <path d="{{ $contact['icon'] }}"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $contact['label'] }}</p>
                                    <p class="mt-0.5 text-sm font-semibold text-brand-950">{{ $contact['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <div class="flex h-full flex-col overflow-hidden rounded-[2rem] border border-brand-100 bg-white p-3 shadow-xl shadow-brand-900/5">
                        <div class="relative flex-1 overflow-hidden rounded-[1.5rem] bg-brand-50">
                            <iframe
                                src="https://www.google.com/maps?q=3.5625923,98.6344111&z=17&hl=id&output=embed"
                                title="Lokasi Sinar Utama Niaga Agro di Setiabudi, Medan"
                                class="h-full min-h-[420px] w-full border-0"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>
                        </div>
                        <div class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-bold text-brand-950">Lokasi Kami</p>
                                <p class="mt-0.5 text-sm text-slate-600">Setiabudi, Medan, Sumatera Utara</p>
                            </div>
                            <a href="https://www.google.com/maps/search/?api=1&query=3.5625923,98.6344111" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-700/20 transition hover:bg-brand-800">
                                Buka di Google Maps
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-4" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h5a.75.75 0 0 1 0 1.5h-5Z" clip-rule="evenodd"/>
                                    <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-brand-950 text-brand-100">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
            <div class="lg:col-span-2">
                <a href="#home" class="flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-100 to-brand-100 text-white">
                        <img src="/images/logo.png" alt="">
                    </span>
                    <span class="leading-tight">
                        <span class="block text-lg font-bold tracking-tight text-white">Sinar Utama</span>
                        <span class="block text-xs font-semibold uppercase tracking-[0.18em] text-brand-300">Niaga Agro</span>
                    </span>
                </a>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-brand-200/80">Menyediakan solusi lengkap obat-obatan pertanian dan pupuk berkualitas untuk mendukung pertanian Indonesia yang lebih produktif dan berkelanjutan.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Navigasi</h3>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a href="#home" class="text-brand-200/80 transition hover:text-sun-300">Home</a></li>
                    <li><a href="#about" class="text-brand-200/80 transition hover:text-sun-300">About</a></li>
                    <li><a href="#produk" class="text-brand-200/80 transition hover:text-sun-300">Produk</a></li>
                    <li><a href="#galeri" class="text-brand-200/80 transition hover:text-sun-300">Galeri</a></li>
                    <li><a href="#kontak" class="text-brand-200/80 transition hover:text-sun-300">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Kontak</h3>
                <ul class="mt-5 space-y-3 text-sm text-brand-200/80">
                    <li>Jl. Setiabudi, Medan, Sumatera Utara</li>
                    <li>+62 812-3456-7890</li>
                    <li>info@sinarutamaagro.co.id</li>
                    <li>Senin - Sabtu, 08.00 - 17.00 WIB</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-6 text-xs text-brand-300 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} Sinar Utama Niaga Agro. Seluruh hak cipta dilindungi.</p>
                <p>Solusi Perlindungan Tanaman Terpercaya</p>
            </div>
        </div>
    </footer>
</body>
</html>
