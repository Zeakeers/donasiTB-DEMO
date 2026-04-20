<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>Semua Campaign - temanbaik.id</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="text-gray-800 antialiased">
    <div class="max-w-md mx-auto bg-white min-h-screen relative shadow-lg pb-20 pt-14">

        <!-- Header -->
        <header
            class="fixed top-0 inset-x-0 w-full max-w-md mx-auto z-50 bg-white shadow-sm border-b border-gray-100 pb-1">
            <div class="px-4 h-14 flex items-center gap-4">
                <a href="/"
                    class="p-2 -ml-2 text-gray-600 hover:text-[#02A6E0] transition-colors rounded-full hover:bg-gray-50 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <h1 class="font-bold text-[#213F9A] text-sm text-center">
                    {{ request('category') ? request('category') : 'Semua Campaign' }}
                </h1>
            </div>
        </header>

        <main class="px-4 pt-4">
            <!-- Search Bar -->
            <div class="relative w-full mb-2">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" placeholder="Cari penggalangan dana..."
                    class="bg-gray-50 border border-gray-200 text-gray-800 text-xs font-medium rounded-xl focus:ring-1 focus:ring-[#02A6E0] focus:border-[#02A6E0] block w-full pl-10 py-3 transition-colors placeholder-gray-400 outline-none shadow-sm">
            </div>

            <!-- Filter & Sort -->
            <div class="flex items-center justify-between mb-4 mt-2">
                <div class="flex gap-2">
                    <button id="btn-filter"
                        class="flex items-center gap-1.5 px-3 py-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] text-[11px] font-semibold hover:bg-blue-50 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                            </path>
                        </svg>
                        Filter
                    </button>
                    <button id="btn-sort"
                        class="flex items-center gap-1.5 px-3 py-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] text-[11px] font-semibold hover:bg-blue-50 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        Urutkan
                    </button>
                </div>
                <!-- Saklar Layout -->
                <button id="toggle-layout-btn"
                    class="p-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] hover:bg-blue-50 transition-colors">
                    <!-- Default grid-cols-2 jadi icon switch ke List ditampilin -->
                    <svg id="layout-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Campaign List (Grid by Default as requested "2 baris/kolom") -->
            <div id="campaign-container"
                class="grid grid-cols-2 gap-3 auto-rows-fr transition-opacity duration-200 ease-in-out opacity-100">
                @forelse($campaigns as $campaign)
                    <div
                        class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow relative">
                        <div
                            class="campaign-img-wrapper w-full aspect-[4/3] bg-gray-200 relative shrink-0 flex items-center justify-center border-b border-gray-100">
                            <img src="{{ $campaign['image'] }}" alt="{{ $campaign['title'] }}"
                                class="w-full h-full object-cover">
                        </div>
                        <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                            <h3 class="font-bold text-xs leading-snug text-gray-800 line-clamp-2 h-8">
                                {{ $campaign['title'] }}
                            </h3>
                            <div class="mt-auto pt-2 text-wrapper-bottom">
                                <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1.5">
                                    <div class="bg-[#02A6E0] h-1.5 rounded-full"
                                        style="width: {{ $campaign['progress_percentage'] }}%"></div>
                                </div>
                                <div class="flex justify-between items-end">
                                    <span
                                        class="font-bold text-[#213F9A] text-[11px] campaign-price">{{ $campaign['amount_raised'] }}</span>
                                    <span class="text-gray-400 text-[9px] font-medium">{{ $campaign['days_left'] }} Hari
                                        lagi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 flex flex-col items-center justify-center py-12 px-4 text-center">
                        <div class="w-16 h-16 bg-blue-50 text-[#02A6E0] rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-gray-800 font-bold mb-1.5">Belum ada campaign</h3>
                        <p class="text-[11px] text-gray-500 mb-6 leading-relaxed">Maaf, belum ada data untuk pencarian atau
                            kategori ini. Yuk berdonasi di campaign lain!</p>
                        <a href="/campaign"
                            class="bg-[#02A6E0] hover:bg-[#213F9A] transition-colors text-white text-xs font-bold py-2.5 px-6 rounded-xl shadow-sm border border-[#02A6E0]">
                            Lihat Semua Campaign
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($campaigns->hasPages())
                <div class="mt-8 flex justify-center pb-2">
                    <nav class="flex items-center gap-1.5">
                        {{-- Previous Page --}}
                        @if ($campaigns->onFirstPage())
                            <span class="p-1.5 border border-gray-100 text-gray-300 rounded-lg cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </span>
                        @else
                            <a href="{{ $campaigns->previousPageUrl() }}" class="p-1.5 border border-gray-200 text-gray-400 rounded-lg hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach(range(1, $campaigns->lastPage()) as $i)
                            @if($i == $campaigns->currentPage())
                                <span class="w-8 h-8 flex items-center justify-center bg-[#02A6E0] text-white font-medium rounded-lg text-sm shadow-sm transition-colors">{{ $i }}</span>
                            @else
                                <a href="{{ $campaigns->url($i) }}" class="w-8 h-8 flex items-center justify-center border border-gray-200 text-gray-600 font-medium rounded-lg text-sm hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">{{ $i }}</a>
                            @endif
                        @endforeach

                        {{-- Next Page --}}
                        @if ($campaigns->hasMorePages())
                            <a href="{{ $campaigns->nextPageUrl() }}" class="p-1.5 border border-gray-200 text-gray-400 rounded-lg hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        @else
                            <span class="p-1.5 border border-gray-100 text-gray-300 rounded-lg cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        @endif
                    </nav>
                </div>
            @endif
        </main>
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

    <!-- Toggle Layout Script & Modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

            const toggleBtn = document.getElementById('toggle-layout-btn');
            const iconPath = document.querySelector('#layout-icon path');
            const container = document.getElementById('campaign-container');
            const items = document.querySelectorAll('.campaign-item');
            const imgWrappers = document.querySelectorAll('.campaign-img-wrapper');
            const textWrappers = document.querySelectorAll('.campaign-text-wrapper');
            const isGridView = true;

            toggleBtn.addEventListener('click', () => {
                container.classList.remove('opacity-100');
                container.classList.add('opacity-0');

                setTimeout(() => {
                    const isCurrentlyList = container.classList.contains('space-y-3');

                    if (isCurrentlyList) {
                        // Switch to Grid
                        container.classList.add('grid', 'grid-cols-2', 'gap-3', 'auto-rows-fr');
                        container.classList.remove('space-y-3');
                        iconPath.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');

                        items.forEach(item => {
                            item.classList.add('flex-col', 'h-full');
                            item.classList.remove('flex-row');
                        });

                        imgWrappers.forEach(w => {
                            w.classList.add('w-full', 'aspect-[4/3]');
                            w.classList.remove('w-[45%]', 'h-28');
                        });

                        textWrappers.forEach(w => {
                            w.classList.remove('w-[55%]', 'justify-between');
                            w.classList.add('w-full', 'flex-1');

                            const title = w.querySelector('h3');
                            if (title) title.classList.replace('text-[11px]', 'text-xs');

                            const bottomWrapper = w.querySelector('.text-wrapper-bottom');
                            if (bottomWrapper) bottomWrapper.classList.add('mt-auto');
                        });
                    } else {
                        // Switch to List
                        container.classList.remove('grid', 'grid-cols-2', 'gap-3', 'auto-rows-fr');
                        container.classList.add('space-y-3');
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
                            w.classList.add('w-[55%]', 'justify-between');
                            w.classList.remove('w-full', 'flex-1');

                            const title = w.querySelector('h3');
                            if (title) title.classList.replace('text-xs', 'text-[11px]');

                            const bottomWrapper = w.querySelector('.text-wrapper-bottom');
                            if (bottomWrapper) bottomWrapper.classList.remove('mt-auto');
                        });
                    }

                    container.classList.remove('opacity-0');
                    container.classList.add('opacity-100');
                }, 200);
            });
        });
    </script>
</body>

</html>