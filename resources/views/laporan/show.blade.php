<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $laporan['title'] }} - DonasiTB</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .mobile-container { max-width: 480px; margin: 0 auto; background-color: #ffffff; min-height: 100vh; position: relative; box-shadow: 0 0 20px rgba(0,0,0,0.05); padding-bottom: 80px; }
        .content-body p { margin-bottom: 1rem; line-height: 1.6; color: #4B5563; font-size: 0.9rem; }
    </style>
</head>
<body class="antialiased text-gray-800 selection:bg-secondary selection:text-white">

    <div class="mobile-container">
        
        <!-- Header / Navigation Bar -->
        <header class="fixed top-0 z-50 bg-white shadow-sm border-b border-gray-100 pb-1" style="width: 100%; max-width: 480px; left: 50%; transform: translateX(-50%);">
            <div class="px-4 h-14 flex items-center justify-between">
                <a href="/laporan" class="p-2 -ml-2 text-gray-600 hover:text-secondary transition-colors rounded-full hover:bg-gray-50 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <h1 class="font-bold text-primary text-sm text-center truncate flex-1 px-4">Detail Laporan</h1>
                <button class="p-2 -mr-2 text-gray-600 hover:text-secondary transition-colors rounded-full hover:bg-gray-50 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                </button>
            </div>
        </header>

        <!-- Cover Image -->
        <div class="w-full h-64 mt-14 bg-gray-200 relative">
            <img src="{{ $laporan['image'] }}" alt="{{ $laporan['title'] }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4">
                <span class="inline-block bg-secondary text-white text-[10px] font-bold px-2.5 py-1 rounded-md mb-2 shadow-sm">{{ $laporan['category'] }}</span>
                <h2 class="text-white font-bold text-xl leading-tight text-shadow">{{ $laporan['title'] }}</h2>
            </div>
        </div>

        <!-- Meta Info -->
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-800">Tim DonasiTB</p>
                    <p class="text-[10px] text-gray-500">Penyalur Resmi</p>
                </div>
            </div>
            <div class="flex items-center text-gray-400 text-xs font-medium bg-gray-50 px-2 py-1.5 rounded-lg">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                {{ $laporan['date'] }}
            </div>
        </div>

        <!-- Content Body -->
        <article class="p-5 font-medium content-body">
            <h3 class="text-primary font-bold text-lg mb-3">Ringkasan</h3>
            <p class="font-semibold text-gray-800 text-[15px] italic mb-6 border-l-4 border-secondary pl-3 bg-blue-50/50 py-2 rounded-r-lg">{{ $laporan['summary'] }}</p>
            
            {!! $laporan['content'] !!}
        </article>

        <!-- Tags -->
        <div class="px-5 pb-6">
            <div class="flex flex-wrap gap-2">
                @foreach($laporan['tags'] as $tag)
                <span class="bg-gray-100 text-gray-600 hover:bg-secondary hover:text-white transition-colors text-[11px] font-semibold px-3 py-1.5 rounded-full cursor-pointer">{{ $tag }}</span>
                @endforeach
            </div>
        </div>

        <!-- Donation CTA Section -->
        <div class="px-5 pb-8">
            <div class="bg-gradient-to-br from-primary to-[#1a327a] rounded-2xl p-6 shadow-lg shadow-primary/20 relative overflow-hidden">
                <!-- Decorative Circle -->
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full"></div>
                
                <div class="relative z-10">
                    <h4 class="text-white font-bold text-lg mb-2 leading-tight">Wujudkan Kebaikan Bersama Mereka</h4>
                    <p class="text-white/80 text-xs font-medium mb-5 leading-relaxed">Donasimu adalah harapan bagi mereka yang sedang berjuang. Mari bantu sekarang.</p>
                    
                    <a href="#" class="inline-flex items-center justify-center gap-2 w-full bg-secondary hover:bg-secondary/90 text-white font-bold py-3.5 rounded-xl transition-all active:scale-[0.98] shadow-md">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        Donasi Sekarang
                    </a>
                </div>
            </div>
        </div>

        <div class="h-2 w-full bg-gray-50"></div>

        <!-- Rekomendasi Berita -->
        @if(count($related) > 0)
        <section class="p-5 pt-6 bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-primary text-base">Baca Berita Lainnya</h3>
                <a href="/laporan" class="text-xs font-semibold text-secondary hover:text-primary">Lihat Semua</a>
            </div>

            <div class="grid grid-cols-2 gap-3 auto-rows-fr">
                @foreach($related as $rek)
                <a href="/laporan/{{ $rek['id'] }}" class="flex flex-col h-full bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-full h-24 bg-gray-200 relative shrink-0">
                        <img src="{{ $rek['image'] }}" alt="{{ $rek['title'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-2.5 flex flex-col flex-1">
                        <h4 class="font-bold text-[11px] leading-snug text-gray-800 line-clamp-2 mb-1">{{ $rek['title'] }}</h4>
                        <div class="mt-auto flex items-center text-gray-400 text-[9px] font-medium pt-1">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $rek['date'] }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

    </div>

</body>
</html>
