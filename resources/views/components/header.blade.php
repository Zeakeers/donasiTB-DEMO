<header id="main-header" class="fixed top-0 w-full max-w-md mx-auto z-50 px-4 py-3 transition-colors duration-300 bg-transparent">
    <div class="flex items-center justify-between gap-3">
        <!-- Logo Text -->
        <div id="header-logo-text" class="font-bold text-white text-lg shrink-0 flex items-center gap-1 transition-colors duration-300">
            <div id="header-logo-bg" class="w-6 h-6 bg-white rounded-full flex items-center justify-center text-[#213F9A] text-xs transition-colors duration-300">TB</div>
            <span id="header-brand-name">temanbaik</span>
        </div>
        
        <!-- Search Bar -->
        <div id="header-search-box" class="flex-1 bg-black/20 backdrop-blur-sm rounded-full flex items-center px-3 py-1.5 border border-white/20 transition-colors duration-300">
            <svg id="header-search-icon" class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="text" placeholder="Cari Program..." class="bg-transparent border-none outline-none text-xs w-full ml-2 placeholder-white/80 text-white" id="header-search-input">
        </div>
        
        <!-- Navigation Icons (from second image, it just shows flags and a search icon? the first image had 3 buttons. I will keep a search/user icon to match the style) -->
        <div id="header-icons-bg" class="flex items-center bg-white/20 backdrop-blur-sm p-1.5 rounded-full border border-white/20 transition-colors duration-300">
            <button class="text-white hover:opacity-80 transition-opacity">
                <svg class="w-5 h-5 mx-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const header = document.getElementById('main-header');
        const logoText = document.getElementById('header-logo-text');
        const logoBg = document.getElementById('header-logo-bg');
        const searchBox = document.getElementById('header-search-box');
        const searchIcon = document.getElementById('header-search-icon');
        const searchInput = document.getElementById('header-search-input');
        const iconsBg = document.getElementById('header-icons-bg');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                // Scrolled state (White background, original colors)
                header.classList.remove('bg-transparent', 'py-3');
                header.classList.add('bg-white', 'shadow-sm', 'py-2');
                
                logoText.classList.remove('text-white');
                logoText.classList.add('text-[#213F9A]');
                
                logoBg.classList.remove('bg-white', 'text-[#213F9A]');
                logoBg.classList.add('bg-[#213F9A]', 'text-white');
                
                searchBox.classList.remove('bg-black/20', 'border-white/20');
                searchBox.classList.add('bg-gray-100', 'border-gray-200');
                
                searchIcon.classList.remove('text-white');
                searchIcon.classList.add('text-gray-400');
                
                searchInput.classList.remove('placeholder-white/80', 'text-white');
                searchInput.classList.add('placeholder-gray-400', 'text-gray-800');

                iconsBg.classList.remove('bg-white/20', 'border-white/20');
                iconsBg.classList.add('bg-gray-100', 'border-gray-200');
                iconsBg.querySelector('button').classList.remove('text-white');
                iconsBg.querySelector('button').classList.add('text-[#02A6E0]');
            } else {
                // Initial state (Transparent background, white elements)
                header.classList.add('bg-transparent', 'py-3');
                header.classList.remove('bg-white', 'shadow-sm', 'py-2');
                
                logoText.classList.add('text-white');
                logoText.classList.remove('text-[#213F9A]');
                
                logoBg.classList.add('bg-white', 'text-[#213F9A]');
                logoBg.classList.remove('bg-[#213F9A]', 'text-white');

                searchBox.classList.add('bg-black/20', 'border-white/20');
                searchBox.classList.remove('bg-gray-100', 'border-gray-200');
                
                searchIcon.classList.add('text-white');
                searchIcon.classList.remove('text-gray-400');
                
                searchInput.classList.add('placeholder-white/80', 'text-white');
                searchInput.classList.remove('placeholder-gray-400', 'text-gray-800');

                iconsBg.classList.add('bg-white/20', 'border-white/20');
                iconsBg.classList.remove('bg-gray-100', 'border-gray-200');
                iconsBg.querySelector('button').classList.add('text-white');
                iconsBg.querySelector('button').classList.remove('text-[#02A6E0]');
            }
        });
    });
</script>
