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
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="text-gray-800 antialiased">
    <div class="max-w-md mx-auto bg-white min-h-screen relative shadow-lg pb-20 pt-14">

        <!-- Header -->
        <header class="fixed top-0 inset-x-0 w-full max-w-md mx-auto z-50 bg-white shadow-sm border-b border-gray-100 pb-1">
            <div class="px-4 h-14 flex items-center gap-4">
                <a href="/" class="p-2 -ml-2 text-gray-600 hover:text-[#02A6E0] transition-colors rounded-full hover:bg-gray-50 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <h1 class="font-bold text-[#213F9A] text-sm text-center">Semua Campaign</h1>
            </div>
        </header>

        <main class="px-4 pt-4">
            <!-- Search Bar -->
            <div class="relative w-full mb-2">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" placeholder="Cari penggalangan dana..." class="bg-gray-50 border border-gray-200 text-gray-800 text-xs font-medium rounded-xl focus:ring-1 focus:ring-[#02A6E0] focus:border-[#02A6E0] block w-full pl-10 py-3 transition-colors placeholder-gray-400 outline-none shadow-sm">
            </div>

            <!-- Filter & Sort -->
            <div class="flex items-center justify-between mb-4 mt-2">
                <div class="flex gap-2">
                    <button class="flex items-center gap-1.5 px-3 py-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] text-[11px] font-semibold hover:bg-blue-50 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filter
                    </button>
                    <button class="flex items-center gap-1.5 px-3 py-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] text-[11px] font-semibold hover:bg-blue-50 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        Urutkan
                    </button>
                </div>
                <!-- Saklar Layout -->
                <button id="toggle-layout-btn" class="p-1.5 border rounded-lg border-[#02A6E0] text-[#02A6E0] hover:bg-blue-50 transition-colors">
                    <!-- Default grid-cols-2 jadi icon switch ke List ditampilin -->
                    <svg id="layout-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Campaign List (Grid by Default as requested "2 baris/kolom") -->
            <div id="campaign-container" class="grid grid-cols-2 gap-3 auto-rows-fr transition-opacity duration-200 ease-in-out opacity-100">
                @foreach($campaigns as $campaign)
                <div class="campaign-item flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow relative">
                    <div class="campaign-img-wrapper w-full aspect-[4/3] bg-gray-200 relative shrink-0 flex items-center justify-center border-b border-gray-100">
                        <img src="{{ $campaign['image'] }}" alt="{{ $campaign['title'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="campaign-text-wrapper w-full p-3 flex flex-col flex-1">
                        <h3 class="font-bold text-xs leading-snug text-gray-800 line-clamp-2 h-8">{{ $campaign['title'] }}</h3>
                        <div class="mt-auto pt-2 text-wrapper-bottom">
                            <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1.5">
                                <div class="bg-[#02A6E0] h-1.5 rounded-full" style="width: {{ $campaign['progress_percentage'] }}%"></div>
                            </div>
                            <div class="flex justify-between items-end">
                                <span class="font-bold text-[#213F9A] text-[11px] campaign-price">{{ $campaign['amount_raised'] }}</span>
                                <span class="text-gray-400 text-[9px] font-medium">{{ $campaign['days_left'] }} Hari lagi</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center pb-2">
                <nav class="flex items-center gap-1.5">
                    <a href="#" class="p-1.5 border border-gray-200 text-gray-400 rounded-lg hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                    <a href="#" class="w-8 h-8 flex items-center justify-center bg-[#02A6E0] text-white font-medium rounded-lg text-sm shadow-sm transition-colors">1</a>
                    <a href="#" class="w-8 h-8 flex items-center justify-center border border-gray-200 text-gray-600 font-medium rounded-lg text-sm hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">2</a>
                    <a href="#" class="w-8 h-8 flex items-center justify-center border border-gray-200 text-gray-600 font-medium rounded-lg text-sm hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">3</a>
                    <span class="px-1 text-gray-400 text-sm">...</span>
                    <a href="#" class="w-8 h-8 flex items-center justify-center border border-gray-200 text-gray-600 font-medium rounded-lg text-sm hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">12</a>
                    <a href="#" class="p-1.5 border border-gray-200 text-gray-400 rounded-lg hover:bg-blue-50 hover:text-[#02A6E0] hover:border-[#02A6E0] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </nav>
            </div>
        </main>
    </div>

    <!-- Toggle Layout Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
