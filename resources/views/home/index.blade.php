<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>temanbaik.id</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <!-- Mobile Container -->
    <div class="max-w-md mx-auto bg-white min-h-screen relative shadow-lg pb-20">

        <x-header />

        <!-- Main content without top padding so banner touches the top under transparent header -->
        <main class="space-y-6">
            <!-- Hero Slider -->
            <div
                class="relative w-full overflow-hidden bg-gray-200 aspect-[4/3] flex flex-col items-center justify-center rounded-b-xl shadow-sm">
                <!-- Banners Container -->
                <div class="absolute inset-0 w-full h-full text-white">
                    <!-- Banner 1 -->
                    <div class="hero-banner absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out flex flex-col items-center justify-center bg-[#213F9A]"
                        style="opacity: 1; z-index: 10;">
                        <svg class="w-12 h-12 opacity-50 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="font-medium text-sm">Banner Utama 1 (Peduli Palestina)</span>
                    </div>
                    <!-- Banner 2 -->
                    <div class="hero-banner absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out flex flex-col items-center justify-center bg-[#02A6E0]"
                        style="opacity: 0; z-index: 0;">
                        <svg class="w-12 h-12 opacity-50 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="font-medium text-sm">Banner Utama 2</span>
                    </div>
                    <!-- Banner 3 -->
                    <div class="hero-banner absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out flex flex-col items-center justify-center bg-gray-500"
                        style="opacity: 0; z-index: 0;">
                        <svg class="w-12 h-12 opacity-50 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="font-medium text-sm">Banner Utama 3</span>
                    </div>
                    <!-- Banner 4 -->
                    <div class="hero-banner absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out flex flex-col items-center justify-center bg-amber-600"
                        style="opacity: 0; z-index: 0;">
                        <svg class="w-12 h-12 opacity-50 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="font-medium text-sm">Banner Utama 4</span>
                    </div>
                </div>

                <div class="absolute bottom-6 left-4 z-20">
                    <button
                        class="bg-[#213F9A] text-white text-sm font-bold px-4 py-2 flex items-center gap-2 hover:bg-[#02A6E0] transition-colors border-2 border-white rounded">
                        Donasi Sekarang
                    </button>
                </div>

                <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-2 z-20">
                    <div class="hero-dot w-2 h-2 rounded-full bg-[#02A6E0] transition-colors duration-300"></div>
                    <div class="hero-dot w-2 h-2 rounded-full bg-white/40 transition-colors duration-300"></div>
                    <div class="hero-dot w-2 h-2 rounded-full bg-white/40 transition-colors duration-300"></div>
                    <div class="hero-dot w-2 h-2 rounded-full bg-white/40 transition-colors duration-300"></div>
                </div>
            </div>

            <!-- Icon Core Program -->
            <section class="-mt-6 relative z-30">
                <div
                    class="bg-white rounded-t-3xl shadow-[0_-4px_20px_rgba(0,0,0,0.04)] px-2 py-6 border-b border-gray-100">
                    <div
                        class="grid grid-cols-3 gap-y-6 gap-x-2 text-center text-[11px] text-[#213F9A] font-bold tracking-tight">
                        <!-- Kurban -->
                        <a href="#"
                            class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform duration-300">
                            <div
                                class="w-12 h-12 flex items-center justify-center text-[#02A6E0] bg-blue-50/80 rounded-full border border-blue-100">
                                <!-- Goat/Kurban icon -->
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9v-2h2v2zm0-4H9V7h2v5zm4 4h-2v-2h2v2zm0-4h-2V7h2v5z" />
                                </svg>
                            </div>
                            <span>Kurban</span>
                        </a>

                        <!-- Palestina -->
                        <a href="#"
                            class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform duration-300">
                            <div
                                class="w-12 h-12 flex items-center justify-center text-[#02A6E0] bg-blue-50/80 rounded-full border border-blue-100">
                                <!-- Dome/Palestina icon -->
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2l-5.5 9h11L12 2zM3 13v8h18v-8H3zm3 6H4v-4h2v4zm4 0H8v-4h2v4zm4 0h-2v-4h2v4zm4 0h-2v-4h2v4z" />
                                </svg>
                            </div>
                            <span>Palestina</span>
                        </a>

                        <!-- Pendidikan -->
                        <a href="#"
                            class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform duration-300">
                            <div
                                class="w-12 h-12 flex items-center justify-center text-[#02A6E0] bg-blue-50/80 rounded-full border border-blue-100">
                                <!-- Education icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <span>Pendidikan</span>
                        </a>

                        <!-- Kemanusiaan -->
                        <a href="#"
                            class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform duration-300">
                            <div
                                class="w-12 h-12 flex items-center justify-center text-[#02A6E0] bg-blue-50/80 rounded-full border border-blue-100">
                                <!-- Heart in hands icon -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                    </path>
                                </svg>
                            </div>
                            <span>Kemanusiaan</span>
                        </a>

                        <!-- Zakat -->
                        <a href="#"
                            class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform duration-300">
                            <div
                                class="w-12 h-12 flex items-center justify-center text-[#02A6E0] bg-blue-50/80 rounded-full border border-blue-100">
                                <!-- Bag with percentage placeholder -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </div>
                            <span>Zakat</span>
                        </a>

                        <!-- Lainnya -->
                        <a href="#"
                            class="flex flex-col items-center gap-2 hover:-translate-y-1 transition-transform duration-300">
                            <div
                                class="w-12 h-12 flex items-center justify-center text-[#02A6E0] bg-blue-50/80 rounded-full border border-blue-100">
                                <!-- Grid icon placeholder -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                                    </path>
                                </svg>
                            </div>
                            <span>Lainnya</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Penggalangan Dana Mendesak -->
            <section class="px-4">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold text-[#213F9A] text-lg">Penggalangan Dana Mendesak</h2>
                    <a href="#" class="text-xs font-semibold text-[#02A6E0] hover:text-[#213F9A]">Lihat Semua</a>
                </div>

                <div class="flex gap-4 overflow-x-auto no-scrollbar pb-2 snap-x">
                    <!-- Card 1 -->
                    <div
                        class="min-w-[260px] max-w-[260px] border border-gray-100 rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.05)] bg-white overflow-hidden flex flex-col shrink-0 snap-start relative">
                        <div
                            class="w-full h-36 bg-gray-200 flex flex-col items-center justify-center border-b border-gray-100 relative">
                            <svg class="w-8 h-8 text-gray-400 mb-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-xs text-gray-500">Image Campaign</span>
                            <div
                                class="absolute bottom-2 right-2 text-[10px] text-white bg-black/50 px-2 py-0.5 rounded-full flex gap-1 items-center">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Verified
                            </div>
                        </div>
                        <div class="p-3.5 flex flex-col flex-grow">
                            <div class="text-xs text-gray-500 mb-1.5 flex items-center gap-1 font-medium">
                                Ramadhan <span class="text-yellow-400">★</span>
                            </div>
                            <h3 class="font-bold text-sm leading-tight text-gray-800 mb-4 h-10 line-clamp-2">
                                RAMADHAN PENUH BERKAH, SAATNYA BERBAGI KEBAIKAN
                            </h3>

                            <div class="mt-auto">
                                <p class="text-[11px] text-gray-500 mb-0.5">Terkumpul</p>
                                <p class="font-bold text-[#213F9A] text-base mb-2">Rp852.618</p>

                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-2">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 9%"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-gray-500 mb-4 font-medium">
                                    <span>9% terkumpul</span>
                                    <span>∞ hari lagi</span>
                                </div>

                                <button
                                    class="w-full bg-[#02A6E0] hover:bg-[#213F9A] transition-colors text-white font-semibold text-sm py-2 rounded-lg flex justify-center items-center gap-1.5 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                    Donasi Sekarang!
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div
                        class="min-w-[260px] max-w-[260px] border border-gray-100 rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.05)] bg-white overflow-hidden flex flex-col shrink-0 snap-start relative">
                        <div
                            class="w-full h-36 bg-gray-200 flex flex-col items-center justify-center border-b border-gray-100 relative">
                            <svg class="w-8 h-8 text-gray-400 mb-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-xs text-gray-500">Image Campaign</span>
                            <div
                                class="absolute bottom-2 right-2 text-[10px] text-white bg-black/50 px-2 py-0.5 rounded-full flex gap-1 items-center">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Verified
                            </div>
                        </div>
                        <div class="p-3.5 flex flex-col flex-grow">
                            <div class="text-xs text-gray-500 mb-1.5 flex items-center gap-1 font-medium">
                                Ramadhan <span class="text-yellow-400">★</span>
                            </div>
                            <h3 class="font-bold text-sm leading-tight text-gray-800 mb-4 h-10 line-clamp-2">
                                SANTUNAN ANAK YATIM DHUAFA
                            </h3>

                            <div class="mt-auto">
                                <p class="text-[11px] text-gray-500 mb-0.5">Terkumpul</p>
                                <p class="font-bold text-[#213F9A] text-base mb-2">Rp300.927</p>

                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-2">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 3%"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-gray-500 mb-4 font-medium">
                                    <span>3% terkumpul</span>
                                    <span>∞ hari lagi</span>
                                </div>

                                <button
                                    class="w-full bg-[#02A6E0] hover:bg-[#213F9A] transition-colors text-white font-semibold text-sm py-2 rounded-lg flex justify-center items-center gap-1.5 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                    Donasi Sekarang!
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div
                        class="min-w-[260px] max-w-[260px] border border-gray-100 rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.05)] bg-white overflow-hidden flex flex-col shrink-0 snap-start relative">
                        <div
                            class="w-full h-36 bg-gray-200 flex flex-col items-center justify-center border-b border-gray-100 relative">
                            <svg class="w-8 h-8 text-gray-400 mb-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-xs text-gray-500">Image Campaign</span>
                        </div>
                        <div class="p-3.5 flex flex-col flex-grow">
                            <div class="text-xs text-gray-500 mb-1.5 flex items-center gap-1 font-medium">
                                Kemanusiaan
                            </div>
                            <h3 class="font-bold text-sm leading-tight text-gray-800 mb-4 h-10 line-clamp-2">
                                BANTUAN DARURAT KORBAN BANJIR BANDANG
                            </h3>

                            <div class="mt-auto">
                                <p class="text-[11px] text-gray-500 mb-0.5">Terkumpul</p>
                                <p class="font-bold text-[#213F9A] text-base mb-2">Rp15.250.000</p>

                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-2">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 45%"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-gray-500 mb-4 font-medium">
                                    <span>45% terkumpul</span>
                                    <span>12 hari lagi</span>
                                </div>

                                <button
                                    class="w-full bg-[#02A6E0] hover:bg-[#213F9A] transition-colors text-white font-semibold text-sm py-2 rounded-lg flex justify-center items-center gap-1.5 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                    Donasi Sekarang!
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div
                        class="min-w-[260px] max-w-[260px] border border-gray-100 rounded-xl shadow-[0_4px_12px_rgba(0,0,0,0.05)] bg-white overflow-hidden flex flex-col shrink-0 snap-start relative">
                        <div
                            class="w-full h-36 bg-gray-200 flex flex-col items-center justify-center border-b border-gray-100 relative">
                            <svg class="w-8 h-8 text-gray-400 mb-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-xs text-gray-500">Image Campaign</span>
                            <div
                                class="absolute bottom-2 right-2 text-[10px] text-white bg-black/50 px-2 py-0.5 rounded-full flex gap-1 items-center">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Verified
                            </div>
                        </div>
                        <div class="p-3.5 flex flex-col flex-grow">
                            <div class="text-xs text-gray-500 mb-1.5 flex items-center gap-1 font-medium">
                                Pendidikan
                            </div>
                            <h3 class="font-bold text-sm leading-tight text-gray-800 mb-4 h-10 line-clamp-2">
                                BEASISWA PENDIDIKAN UNTUK PENGHAFAL QURAN
                            </h3>

                            <div class="mt-auto">
                                <p class="text-[11px] text-gray-500 mb-0.5">Terkumpul</p>
                                <p class="font-bold text-[#213F9A] text-base mb-2">Rp4.100.000</p>

                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-2">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 25%"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-gray-500 mb-4 font-medium">
                                    <span>25% terkumpul</span>
                                    <span>5 hari lagi</span>
                                </div>

                                <button
                                    class="w-full bg-[#02A6E0] hover:bg-[#213F9A] transition-colors text-white font-semibold text-sm py-2 rounded-lg flex justify-center items-center gap-1.5 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                        </path>
                                    </svg>
                                    Donasi Sekarang!
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Campaign Terbaru List -->
            <section class="px-4 mt-8">
                <!-- Filter & Sort -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex gap-2">
                        <button id="btn-filter"
                            class="flex items-center gap-1.5 px-3 py-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] text-[11px] font-semibold hover:bg-blue-50 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                </path>
                            </svg>
                            Filter
                        </button>
                        <button id="btn-sort"
                            class="flex items-center gap-1.5 px-3 py-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] text-[11px] font-semibold hover:bg-blue-50 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                            Urutkan
                        </button>
                    </div>
                    <button id="toggle-layout-btn"
                        class="p-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] hover:bg-blue-50 transition-colors">
                        <svg id="layout-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                            </path>
                        </svg>
                    </button>
                </div>

                <!-- Campaign List -->
                <div id="campaign-container" class="space-y-3 transition-opacity duration-200 ease-in-out opacity-100">
                    <!-- Campaign Item 1 -->
                    <div
                        class="campaign-item flex flex-row bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-[45%] h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <!-- Placeholder Image -->
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-[55%] p-3 flex flex-col justify-between">
                            <h3 class="font-bold text-xs leading-snug text-gray-800 line-clamp-2">Kurban Sapi 1/7 untuk
                                Aceh & Sumatera</h3>
                            <div class="mt-2 text-wrapper-bottom">
                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1.5">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 15%"></div>
                                </div>
                                <div class="flex justify-between items-end">
                                    <span class="font-bold text-[#213F9A] text-[11px] campaign-price">Rp
                                        17.700.180</span>
                                    <span class="text-[9px] text-gray-500 font-medium campaign-days">41 Hari lagi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campaign Item 2 -->
                    <div
                        class="campaign-item flex flex-row bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-[45%] h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-[55%] p-3 flex flex-col justify-between">
                            <h3 class="font-bold text-xs leading-snug text-gray-800 line-clamp-2">Kurban untuk Sudan
                            </h3>
                            <div class="mt-2 text-wrapper-bottom">
                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1.5">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 5%"></div>
                                </div>
                                <div class="flex justify-between items-end">
                                    <span class="font-bold text-[#213F9A] text-[11px] campaign-price">Rp
                                        19.650.000</span>
                                    <span class="text-[9px] text-gray-500 font-medium campaign-days">40 Hari lagi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campaign Item 3 -->
                    <div
                        class="campaign-item flex flex-row bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-[45%] h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-[55%] p-3 flex flex-col justify-between">
                            <h3 class="font-bold text-xs leading-snug text-gray-800 line-clamp-2">Sedekah Pangan untuk
                                Sumatera, Sudan, dan Palestina</h3>
                            <div class="mt-2 text-wrapper-bottom">
                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1.5">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 45%"></div>
                                </div>
                                <div class="flex justify-between items-end">
                                    <span class="font-bold text-[#213F9A] text-[11px] campaign-price">Rp
                                        215.475.063</span>
                                    <span class="text-[9px] text-gray-500 font-medium campaign-days">∞</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campaign Item 4 -->
                    <div
                        class="campaign-item flex flex-row bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-[45%] h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-[55%] p-3 flex flex-col justify-between">
                            <h3 class="font-bold text-xs leading-snug text-gray-800 line-clamp-2">Sedekah daging untuk
                                Indonesia Palestina</h3>
                            <div class="mt-2 text-wrapper-bottom">
                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1.5">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: 8%"></div>
                                </div>
                                <div class="flex justify-between items-end">
                                    <span class="font-bold text-[#213F9A] text-[11px] campaign-price">Rp 580.000</span>
                                    <button
                                        class="bg-blue-50 p-1 rounded-full text-[#02A6E0] hover:bg-[#02A6E0] hover:text-white transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 mb-2 flex justify-center pb-8">
                    <button
                        class="bg-[#02A6E0] hover:bg-[#213F9A] text-white px-10 py-2.5 rounded-full font-bold text-sm shadow-md transition-colors w-2/3">Lihat
                        Semua</button>
                </div>
            </section>

            <!-- Statistics Banner -->
            <section
                class="bg-[#213F9A] text-white py-6 px-4 flex justify-between items-center w-full shadow-inner relative overflow-hidden">
                <!-- Background Pattern overlay just for aesthetic -->
                <div
                    class="absolute inset-0 opacity-[0.03] bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjEiIGZpbGw9IiNmZmZmZmYiLz48L3N2Zz4=')]">
                </div>

                <div class="flex items-center gap-3 w-1/2 relative z-10 pl-1">
                    <svg class="w-10 h-10 shrink-0 relative top-1 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                        </path>
                    </svg>
                    <div>
                        <div class="font-bold text-lg leading-tight">64.233</div>
                        <div class="text-[11px] text-blue-100 tracking-wide mt-0.5">#Orang telah berdonasi</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 w-1/2 justify-end border-l border-white/20 pl-4 pr-1 relative z-10">
                    <svg class="w-10 h-10 shrink-0 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                        <path fill-rule="evenodd"
                            d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <div class="text-left w-full max-w-[120px]">
                        <div class="font-bold text-[15px] leading-tight">Rp987.242.978</div>
                        <div class="text-[11px] text-blue-100 tracking-wide mt-0.5">#DanaTerkumpul</div>
                    </div>
                </div>
            </section>

            </section>
        </main>

        <x-footer />

        <x-bottom-nav />

        <!-- Bottom Sheet Backdrop -->
        <div id="bottom-sheet-backdrop"
            class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none transition-opacity duration-300 h-screen w-screen"
            style="max-width: 448px; left: 50%; transform: translateX(-50%);"></div>

        <!-- Bottom Sheet Modal -->
        <div id="bottom-sheet"
            class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white rounded-t-3xl z-50 transform translate-y-full transition-transform duration-300 ease-in-out flex flex-col max-h-[80vh] shadow-[0_-10px_40px_rgba(0,0,0,0.1)]">
            <!-- Drag Handle -->
            <div class="flex justify-center p-3 pb-1 cursor-pointer" id="close-sheet-handle">
                <div class="w-12 h-1.5 bg-gray-200 rounded-full"></div>
            </div>

            <!-- Header -->
            <div class="px-5 pb-3 border-b border-gray-100 flex justify-between items-center mt-2">
                <h3 id="sheet-title" class="font-bold text-[#213F9A] text-lg">Menu</h3>
                <button id="close-sheet-btn"
                    class="text-gray-400 hover:text-[#02A6E0] p-1 bg-gray-50 rounded-full transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- Content Area -->
            <div id="sheet-content" class="p-5 overflow-y-auto">
                <!-- Dynamic Content Injected Here -->
            </div>
        </div>

    </div>

    <!-- Script Slider -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const banners = document.querySelectorAll('.hero-banner');
            const dots = document.querySelectorAll('.hero-dot');
            let currentIndex = 0;
            let direction = 1;

            if (banners.length === 0) return;

            function showBanner(index) {
                banners.forEach((banner, i) => {
                    banner.style.opacity = i === index ? '1' : '0';
                    banner.style.zIndex = i === index ? '10' : '0';
                });
                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.classList.add('bg-[#02A6E0]');
                        dot.classList.remove('bg-white/40');
                    } else {
                        dot.classList.add('bg-white/40');
                        dot.classList.remove('bg-[#02A6E0]');
                    }
                });
            }

            setInterval(() => {
                currentIndex += direction;

                // Set the loop boundary with direction bouncing back and forth
                // Index length is 4 (0, 1, 2, 3)
                if (currentIndex >= banners.length - 1) {
                    currentIndex = banners.length - 1;
                    direction = -1; // change dir back
                } else if (currentIndex <= 0) {
                    currentIndex = 0;
                    direction = 1; // change dir forward
                }

                showBanner(currentIndex);
            }, 10000); // 10 detik

            // --- Bottom Sheet Logic ---
            const btnFilter = document.getElementById('btn-filter');
            const btnSort = document.getElementById('btn-sort');
            const sheetBackdrop = document.getElementById('bottom-sheet-backdrop');
            const sheet = document.getElementById('bottom-sheet');
            const closeHandle = document.getElementById('close-sheet-handle');
            const closeBtn = document.getElementById('close-sheet-btn');
            const sheetTitle = document.getElementById('sheet-title');
            const sheetContent = document.getElementById('sheet-content');

            const filterHtml = `
                <div class="space-y-5">
                    <div>
                        <h4 class="font-bold text-sm mb-3 text-gray-700">Kategori Program</h4>
                        <div class="flex flex-wrap gap-2">
                            <button class="px-4 py-2 border border-[#02A6E0] bg-blue-50 text-[#02A6E0] rounded-full text-xs font-semibold scale-95 hover:scale-100 transition-transform">Semua</button>
                            <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-xs hover:border-[#02A6E0] hover:text-[#02A6E0] transition-colors">Kurban</button>
                            <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-xs hover:border-[#02A6E0] hover:text-[#02A6E0] transition-colors">Zakat</button>
                            <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-xs hover:border-[#02A6E0] hover:text-[#02A6E0] transition-colors">Kemanusiaan</button>
                            <button class="px-4 py-2 border border-gray-200 text-gray-600 rounded-full text-xs hover:border-[#02A6E0] hover:text-[#02A6E0] transition-colors">Pendidikan</button>
                        </div>
                    </div>
                    <button class="w-full bg-[#02A6E0] text-white font-bold py-3.5 rounded-xl shadow mt-6 hover:bg-[#213F9A] transition-colors" onclick="closeSheet()">Terapkan Filter</button>
                </div>
            `;

            const sortHtml = `
                <div class="space-y-3">
                    <label class="flex items-center justify-between p-4 border border-[#02A6E0] bg-blue-50/50 rounded-xl cursor-pointer transition-colors shadow-sm">
                        <span class="font-semibold text-sm text-[#213F9A]">Terbaru</span>
                        <input type="radio" name="sort" checked class="w-4 h-4 text-[#02A6E0] focus:ring-[#02A6E0]">
                    </label>
                    <label class="flex items-center justify-between p-4 border border-gray-100 bg-white rounded-xl cursor-pointer hover:border-[#02A6E0] hover:bg-blue-50/30 transition-colors">
                        <span class="font-medium text-sm text-gray-700">Paling Mendesak</span>
                        <input type="radio" name="sort" class="w-4 h-4 text-[#02A6E0] focus:ring-[#02A6E0]">
                    </label>
                    <label class="flex items-center justify-between p-4 border border-gray-100 bg-white rounded-xl cursor-pointer hover:border-[#02A6E0] hover:bg-blue-50/30 transition-colors">
                        <span class="font-medium text-sm text-gray-700">Sisa Waktu Sedikit</span>
                        <input type="radio" name="sort" class="w-4 h-4 text-[#02A6E0] focus:ring-[#02A6E0]">
                    </label>
                </div>
                <button class="w-full bg-[#02A6E0] text-white font-bold py-3.5 rounded-xl shadow mt-6 hover:bg-[#213F9A] transition-colors" onclick="closeSheet()">Terapkan Urutan</button>
            `;

            function openSheet(title, html) {
                sheetTitle.textContent = title;
                sheetContent.innerHTML = html;

                sheetBackdrop.classList.remove('opacity-0', 'pointer-events-none');
                sheetBackdrop.classList.add('opacity-100');

                sheet.classList.remove('translate-y-full');
                sheet.classList.add('translate-y-0');
            }

            window.closeSheet = function () {
                sheetBackdrop.classList.remove('opacity-100');
                sheetBackdrop.classList.add('opacity-0', 'pointer-events-none');

                sheet.classList.remove('translate-y-0');
                sheet.classList.add('translate-y-full');
            }

            btnFilter.addEventListener('click', () => openSheet('Filter Campaign', filterHtml));
            btnSort.addEventListener('click', () => openSheet('Urutkan Campaign', sortHtml));
            sheetBackdrop.addEventListener('click', closeSheet);
            closeBtn.addEventListener('click', closeSheet);
            closeHandle.addEventListener('click', closeSheet);

            // --- Grid vs List Layout Toggle Logic ---
            const toggleBtn = document.getElementById('toggle-layout-btn');
            const container = document.getElementById('campaign-container');
            const items = document.querySelectorAll('.campaign-item');
            const imgWrappers = document.querySelectorAll('.campaign-img-wrapper');
            const textWrappers = document.querySelectorAll('.campaign-text-wrapper');
            const iconPath = toggleBtn.querySelector('path');

            let isGrid = false; // Default is list

            toggleBtn.addEventListener('click', function () {
                // Smooth cross-fade out
                container.classList.remove('opacity-100');
                container.classList.add('opacity-0');

                setTimeout(() => {
                    isGrid = !isGrid;

                    if (isGrid) {
                        // Activate Grid Mode
                        container.classList.remove('space-y-3');
                        container.classList.add('grid', 'grid-cols-2', 'gap-3', 'auto-rows-fr');

                        // Replace icon with List Icon indicating they can switch back
                        iconPath.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');

                        items.forEach(item => {
                            item.classList.remove('flex-row');
                            item.classList.add('flex-col', 'h-full');
                        });

                        imgWrappers.forEach(w => {
                            w.classList.remove('w-[45%]', 'h-28');
                            w.classList.add('w-full', 'aspect-[4/3]');
                        });

                        textWrappers.forEach(w => {
                            w.classList.remove('w-[55%]');
                            w.classList.add('w-full', 'flex-grow');

                            // Adjust text sizes for grid view since it's narrower
                            const title = w.querySelector('h3');
                            if (title) title.classList.replace('text-xs', 'text-[10px]');

                            const bottomWrapper = w.querySelector('.text-wrapper-bottom');
                            if (bottomWrapper) bottomWrapper.classList.add('mt-2');
                        });
                    } else {
                        // Activate List Mode
                        container.classList.add('space-y-3');
                        container.classList.remove('grid', 'grid-cols-2', 'gap-3', 'auto-rows-fr');

                        // Replace icon with Grid Icon
                        iconPath.setAttribute('d', 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z');

                        items.forEach(item => {
                            item.classList.add('flex-row');
                            item.classList.remove('flex-col', 'h-full');
                        });

                        imgWrappers.forEach(w => {
                            w.classList.add('w-[45%]', 'h-28');
                            w.classList.remove('w-full', 'aspect-[4/3]');
                        });

                        textWrappers.forEach(w => {
                            w.classList.add('w-[55%]');
                            w.classList.remove('w-full', 'flex-grow');

                            // Revert text sizes
                            const title = w.querySelector('h3');
                            if (title) title.classList.replace('text-[10px]', 'text-xs');

                            const bottomWrapper = w.querySelector('.text-wrapper-bottom');
                            if (bottomWrapper) bottomWrapper.classList.remove('mt-2');
                        });
                    }

                    // Smooth cross-fade in
                    container.classList.remove('opacity-0');
                    container.classList.add('opacity-100');

                }, 200); // Wait for fade out to complete before swapping classes
            });
        });
    </script>
</body>

</html>