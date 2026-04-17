<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>Laporan - temanbaik.id</title>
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

<body class="bg-gray-50 text-gray-800 antialiased pt-16">
    <!-- Mobile Container -->
    <div class="max-w-md mx-auto bg-white min-h-screen relative shadow-lg pb-20">

        <x-header />

        <!-- Main content -->
        <main class="space-y-6 pt-4">
            <!-- Hero Slider Laporan -->
            <div class="px-4">
                <div
                    class="relative w-full overflow-hidden bg-gray-200 aspect-[16/9] flex flex-col items-center justify-center rounded-xl shadow-sm mb-4">
                    <!-- Banners Container -->
                    <div class="absolute inset-0 w-full h-full text-white">
                        <!-- Banner 1 -->
                        <div class="hero-banner absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out flex flex-col items-center justify-center bg-gray-300"
                            style="opacity: 1; z-index: 10;">
                            <img src="https://images.unsplash.com/photo-1544256718-3bcf237f3974?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="News Image 1" class="w-full h-full object-cover">
                        </div>
                        <!-- Banner 2 -->
                        <div class="hero-banner absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out flex flex-col items-center justify-center bg-gray-400"
                            style="opacity: 0; z-index: 0;">
                            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="News Image 2" class="w-full h-full object-cover">
                        </div>
                        <!-- Banner 3 -->
                        <div class="hero-banner absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out flex flex-col items-center justify-center bg-gray-500"
                            style="opacity: 0; z-index: 0;">
                            <img src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                alt="News Image 3" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Label Headline -->
                    <div class="absolute top-3 left-3 z-20">
                        <span class="bg-white text-[#02A6E0] text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                            Headline
                        </span>
                    </div>

                    <!-- Navigation Arrows -->
                    <button
                        class="absolute left-2 top-1/2 -translate-y-1/2 z-20 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md text-[#02A6E0] transition-colors hover:bg-blue-50"
                        id="prev-banner">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </button>
                    <button
                        class="absolute right-2 top-1/2 -translate-y-1/2 z-20 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md text-[#02A6E0] transition-colors hover:bg-blue-50"
                        id="next-banner">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dots -->
                    <div class="absolute bottom-3 left-0 right-0 flex justify-center gap-1.5 z-20">
                        <div class="hero-dot w-2 h-2 rounded-full bg-white transition-colors duration-300"></div>
                        <div class="hero-dot w-2 h-2 rounded-full bg-white/50 transition-colors duration-300"></div>
                        <div class="hero-dot w-2 h-2 rounded-full bg-white/50 transition-colors duration-300"></div>
                    </div>
                </div>
                <!-- Headline Text -->
                <div class="w-full">
                    <h2 id="headline-text"
                        class="text-[#213F9A] font-bold text-lg leading-tight transition-opacity duration-300">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit
                    </h2>
                </div>
            </div>

            <!-- Campaign Terbaru List -->
            <section class="px-4 mt-6 border-t border-gray-100 pt-4">
                <!-- Filter & Sort -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex gap-2">
                        <button id="btn-filter"
                            class="flex items-center gap-1.5 px-4 py-2 border rounded-xl border-[#02A6E0] text-[#02A6E0] text-sm font-semibold hover:bg-blue-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                </path>
                            </svg>
                            Filter
                        </button>
                        <button id="btn-sort"
                            class="flex items-center gap-1.5 px-4 py-2 border rounded-xl border-[#02A6E0] text-[#02A6E0] text-sm font-semibold hover:bg-blue-50 transition-colors">
                            <span class="mr-1 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </span>
                            Urutkan
                        </button>
                    </div>
                    <button id="toggle-layout-btn"
                        class="p-2 border rounded-xl border-[#02A6E0] text-[#02A6E0] hover:bg-blue-50 transition-colors">
                        <!-- Icon Grid default (since it's in grid mode by default initially it should show switch to list, but looking at layout it might be standard to show grid icon. Wait, the user wants grid by default, so the icon should probably be a list icon to switch TO list. Let's make it list icon) -->
                        <svg id="layout-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

                <!-- Campaign List (Grid by Default) -->
                <div id="campaign-container"
                    class="grid grid-cols-2 gap-3 auto-rows-fr transition-opacity duration-200 ease-in-out opacity-100 pb-6">

                    <!-- News Item 1 -->
                    <div
                        class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm shadow-black/5 hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-full h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                            <h3 class="font-bold text-xs leading-snug text-[#213F9A] line-clamp-2 h-8">Lorem ipsum dolor sit amet consectetur adipiscing elit</h3>
                            <p class="news-summary text-[10px] text-gray-500 mt-1.5 line-clamp-2 flex-grow">Pemerintah telah menyalurkan bantuan berupa sembako dan kebutuhan operasional sehari-hari.</p>
                            <div class="mt-auto pt-2 text-wrapper-bottom w-full">
                                <div class="flex items-center text-gray-400 text-[9px] font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    12 Okt 2023
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- News Item 2 -->
                    <div
                        class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm shadow-black/5 hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-full h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                            <h3 class="font-bold text-xs leading-snug text-[#213F9A] line-clamp-2 h-8">Sed do eiusmod tempor incididunt ut labore</h3>
                            <p class="news-summary text-[10px] text-gray-500 mt-1.5 line-clamp-2 flex-grow">Distribusi berjalan lancar, masyarakat menyambut antusias program rutin kemanusiaan ini.</p>
                            <div class="mt-auto pt-2 text-wrapper-bottom w-full">
                                <div class="flex items-center text-gray-400 text-[9px] font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    10 Okt 2023
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- News Item 3 -->
                    <div
                        class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm shadow-black/5 hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-full h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                            <h3 class="font-bold text-xs leading-snug text-[#213F9A] line-clamp-2 h-8">Ut enim ad minim veniam quis nostrud exercitation</h3>
                            <p class="news-summary text-[10px] text-gray-500 mt-1.5 line-clamp-2 flex-grow">Kesehatan adalah bagian penting dari setiap pertumbuhan masyarakat modern yang berkelanjutan.</p>
                            <div class="mt-auto pt-2 text-wrapper-bottom w-full">
                                <div class="flex items-center text-gray-400 text-[9px] font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    08 Okt 2023
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- News Item 4 -->
                    <div
                        class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm shadow-black/5 hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-full h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                            <h3 class="font-bold text-xs leading-snug text-[#213F9A] line-clamp-2 h-8">Duis aute irure dolor in reprehenderit in voluptate</h3>
                            <p class="news-summary text-[10px] text-gray-500 mt-1.5 line-clamp-2 flex-grow">Berita ini berisikan informasi penting seputar dunia kemanusiaan internasional saat ini.</p>
                            <div class="mt-auto pt-2 text-wrapper-bottom w-full">
                                <div class="flex items-center text-gray-400 text-[9px] font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    05 Okt 2023
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- News Item 5 -->
                    <div
                        class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm shadow-black/5 hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-full h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                            <h3 class="font-bold text-xs leading-snug text-[#213F9A] line-clamp-2 h-8">Excepteur sint occaecat cupidatat non proident</h3>
                            <p class="news-summary text-[10px] text-gray-500 mt-1.5 line-clamp-2 flex-grow">Inilah rincian penyaluran bantuan yang telah diamanatkan oleh para donatur setia.</p>
                            <div class="mt-auto pt-2 text-wrapper-bottom w-full">
                                <div class="flex items-center text-gray-400 text-[9px] font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    02 Okt 2023
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- News Item 6 -->
                    <div
                        class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm shadow-black/5 hover:shadow-md transition-shadow">
                        <div
                            class="campaign-img-wrapper w-full h-28 bg-gray-200 relative shrink-0 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                            <h3 class="font-bold text-xs leading-snug text-[#213F9A] line-clamp-2 h-8">Sunt in culpa qui officia deserunt mollit anim id</h3>
                            <p class="news-summary text-[10px] text-gray-500 mt-1.5 line-clamp-2 flex-grow">Kolaborasi bersama pihak terkait telah membuahkan hasil nyata dalam peningkatan pelayanan.</p>
                            <div class="mt-auto pt-2 text-wrapper-bottom w-full">
                                <div class="flex items-center text-gray-400 text-[9px] font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    01 Okt 2023
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-4 flex justify-center pb-2">
                    <nav class="flex items-center gap-1.5">
                        <a href="#"
                            class="p-1.5 border border-gray-200 text-gray-400 rounded-lg hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 flex items-center justify-center bg-[#02A6E0] text-white font-medium rounded-lg text-sm shadow-sm transition-colors">1</a>
                        <a href="#"
                            class="w-8 h-8 flex items-center justify-center border border-gray-200 text-gray-600 font-medium rounded-lg text-sm hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">2</a>
                        <a href="#"
                            class="w-8 h-8 flex items-center justify-center border border-gray-200 text-gray-600 font-medium rounded-lg text-sm hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">3</a>
                        <span class="px-1 text-gray-400 text-sm">...</span>
                        <a href="#"
                            class="w-8 h-8 flex items-center justify-center border border-gray-200 text-gray-600 font-medium rounded-lg text-sm hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">12</a>
                        <a href="#"
                            class="p-1.5 border border-gray-200 text-gray-400 rounded-lg hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                    </nav>
                </div>

            </section>
        </main>

        <x-footer />
        <x-bottom-nav />

        <!-- Bottom Sheet Logic/Backdrop from Home can be extracted to component or copied here -->
        <div id="bottom-sheet-backdrop"
            class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none transition-opacity duration-300 h-screen w-screen"
            style="max-width: 448px; left: 50%; transform: translateX(-50%);"></div>

        <div id="bottom-sheet"
            class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white rounded-t-3xl z-50 transform translate-y-full transition-transform duration-300 ease-in-out flex flex-col max-h-[80vh] shadow-[0_-10px_40px_rgba(0,0,0,0.1)]">
            <div class="flex justify-center p-3 pb-1 cursor-pointer" id="close-sheet-handle">
                <div class="w-12 h-1.5 bg-gray-200 rounded-full"></div>
            </div>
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
            <div id="sheet-content" class="p-5 overflow-y-auto"></div>
        </div>

    </div>

    <!-- Script Slider & Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Data Headline Text
            const headlines = [
                "Lorem ipsum dolor sit amet, consectetur adipiscing elit",
                "Sed do eiusmod tempor incididunt ut labore et dolore magna",
                "Ut enim ad minim veniam, quis nostrud exercitation ullamco"
            ];

            const banners = document.querySelectorAll('.hero-banner');
            const dots = document.querySelectorAll('.hero-dot');
            const headlineText = document.getElementById('headline-text');
            const btnPrev = document.getElementById('prev-banner');
            const btnNext = document.getElementById('next-banner');

            let currentIndex = 0;
            let timer;

            if (banners.length > 0) {
                function showBanner(index) {
                    banners.forEach((banner, i) => {
                        banner.style.opacity = i === index ? '1' : '0';
                        banner.style.zIndex = i === index ? '10' : '0';
                    });
                    dots.forEach((dot, i) => {
                        if (i === index) {
                            dot.classList.add('bg-white');
                            dot.classList.remove('bg-white/50');
                        } else {
                            dot.classList.add('bg-white/50');
                            dot.classList.remove('bg-white');
                        }
                    });

                    // Update text with fade effect
                    headlineText.style.opacity = '0';
                    setTimeout(() => {
                        headlineText.textContent = headlines[index];
                        headlineText.style.opacity = '1';
                    }, 300);
                }

                function nextBanner() {
                    currentIndex = (currentIndex + 1) % banners.length;
                    showBanner(currentIndex);
                    resetTimer();
                }

                function prevBanner() {
                    currentIndex = (currentIndex - 1 + banners.length) % banners.length;
                    showBanner(currentIndex);
                    resetTimer();
                }

                function resetTimer() {
                    clearInterval(timer);
                    timer = setInterval(nextBanner, 6000);
                }

                btnNext.addEventListener('click', nextBanner);
                btnPrev.addEventListener('click', prevBanner);

                resetTimer(); // Start slider
            }

            // --- Layout Toggle Logic ---
            const toggleBtn = document.getElementById('toggle-layout-btn');
            const container = document.getElementById('campaign-container');
            const items = document.querySelectorAll('.campaign-item');
            const imgWrappers = document.querySelectorAll('.campaign-img-wrapper');
            const textWrappers = document.querySelectorAll('.campaign-text-wrapper');
            const titles = document.querySelectorAll('.campaign-item h3');
            const iconPath = toggleBtn.querySelector('path');

            // Default is grid for Laporan as requested
            let isGrid = true;

            toggleBtn.addEventListener('click', function () {
                container.classList.remove('opacity-100');
                container.classList.add('opacity-0');

                setTimeout(() => {
                    isGrid = !isGrid;

                    if (isGrid) {
                        // Activate Grid Mode
                        container.classList.remove('space-y-3', 'flex', 'flex-col');
                        container.classList.add('grid', 'grid-cols-2', 'gap-3', 'auto-rows-fr');

                        // Switch to List Icon
                        iconPath.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');

                        items.forEach(item => {
                            item.classList.remove('flex-row', 'items-start');
                            item.classList.add('flex-col', 'h-full');
                        });

                        imgWrappers.forEach(w => {
                            w.classList.remove('w-[45%]', 'h-28');
                            w.classList.add('w-full', 'h-28');
                        });

                        textWrappers.forEach(w => {
                            w.classList.remove('w-[55%]', 'p-3', 'justify-between');
                            w.classList.add('w-full', 'p-3', 'flex-1');
                        });

                        titles.forEach(t => {
                            t.classList.add('h-8'); // fix height for grid
                        });

                        // Adjust bottom wrapper
                        document.querySelectorAll('.text-wrapper-bottom').forEach(b => {
                            b.classList.remove('mt-1');
                            b.classList.add('mt-auto', 'pt-2');
                        });

                    } else {
                        // Activate List Mode
                        container.classList.remove('grid', 'grid-cols-2', 'gap-3', 'auto-rows-fr');
                        container.classList.add('space-y-3', 'flex', 'flex-col');

                        // Switch to Grid Icon
                        iconPath.setAttribute('d', 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z');

                        items.forEach(item => {
                            item.classList.remove('flex-col', 'h-full');
                            item.classList.add('flex-row', 'items-start');
                        });

                        imgWrappers.forEach(w => {
                            w.classList.remove('w-full', 'h-28');
                            w.classList.add('w-[45%]', 'h-28');
                        });

                        textWrappers.forEach(w => {
                            w.classList.remove('w-full', 'p-3', 'flex-1');
                            w.classList.add('w-[55%]', 'p-3', 'justify-between');
                        });

                        titles.forEach(t => {
                            t.classList.remove('h-8');
                        });

                        document.querySelectorAll('.text-wrapper-bottom').forEach(b => {
                            b.classList.remove('mt-auto', 'pt-2');
                            b.classList.add('mt-1');
                        });
                    }

                    container.classList.remove('opacity-0');
                    container.classList.add('opacity-100');
                }, 200);
            });

            // --- Bottom Sheet logic same as home ---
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
                        <span class="font-medium text-sm text-gray-700">Terlama</span>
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

            if (btnFilter) btnFilter.addEventListener('click', () => openSheet('Filter Laporan', filterHtml));
            if (btnSort) btnSort.addEventListener('click', () => openSheet('Urutkan Laporan', sortHtml));
            sheetBackdrop.addEventListener('click', closeSheet);
            closeBtn.addEventListener('click', closeSheet);
            closeHandle.addEventListener('click', closeSheet);
        });
    </script>
</body>

</html>