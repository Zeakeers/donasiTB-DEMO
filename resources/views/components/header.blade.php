@php
    $isHome = request()->is('/');
@endphp

<header id="main-header"
    class="fixed top-0 w-full max-w-md mx-auto z-50 px-4 transition-colors duration-300 {{ $isHome ? 'bg-transparent py-3' : 'bg-white shadow-sm py-2' }}">
    <div class="flex items-center justify-between gap-3">
        <!-- Logo -->
        <div class="shrink-0 flex items-center h-10 w-[140px] relative transition-colors duration-300">
            @if($isHome)
                <img id="header-logo-white" src="{{ asset('images/logo/Teman Baik Logo OK Horizontal White-01.png') }}"
                    alt="Teman Baik Logo" class="h-full max-w-full object-contain py-1 pointer-events-none">
                <img id="header-logo-color" src="{{ asset('images/logo/Teman Baik Logo OK Horizontal Original-01-01.png') }}"
                    alt="Teman Baik Logo" class="hidden h-full max-w-full object-contain py-[5px] pointer-events-none">
            @else
                <img id="header-logo-color" src="{{ asset('images/logo/Teman Baik Logo OK Horizontal Original-01-01.png') }}"
                    alt="Teman Baik Logo" class="h-full max-w-full object-contain py-[5px] pointer-events-none">
            @endif
        </div>

        <!-- Right Side: Expandable Search Bar -->
        <div class="flex items-center justify-end flex-1 h-10 w-full">
            <div id="search-container"
                class="group relative flex items-center justify-end {{ $isHome ? 'w-10 hover:w-full focus-within:w-full bg-black/20 hover:bg-white focus-within:bg-white border-white/20 hover:border-gray-200 cursor-pointer' : 'w-full bg-gray-100 border-gray-200' }} border focus-within:border-gray-200 rounded-full transition-all duration-500 ease-in-out h-9 overflow-hidden"
                {!! $isHome ? 'onclick="document.getElementById(\'header-search-input\').focus()"' : '' !!}>
                <input type="text" id="header-search-input" placeholder="Peduli Palestina"
                    class="absolute left-0 w-full h-full bg-transparent border-none outline-none text-xs pl-4 pr-10 {{ $isHome ? 'opacity-0 group-hover:opacity-100 focus-within:opacity-100' : 'opacity-100' }} transition-opacity duration-500 text-gray-800 placeholder-gray-400 cursor-text">
                <button id="header-search-btn"
                    class="absolute right-0 w-9 h-9 flex items-center justify-center shrink-0 rounded-full {{ $isHome ? 'text-white group-hover:text-gray-600 group-focus-within:text-gray-600' : 'text-gray-600' }} transition-colors duration-300">
                    <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isHome = {{ $isHome ? 'true' : 'false' }};
        if (!isHome) return;

        const header = document.getElementById('main-header');
        const logoWhite = document.getElementById('header-logo-white');
        const logoColor = document.getElementById('header-logo-color');
        const searchContainer = document.getElementById('search-container');
        const searchInput = document.getElementById('header-search-input');
        const searchBtn = document.getElementById('header-search-btn');

        function updateHeader() {
            if (window.scrollY > 50) {
                // SCROLLED STATE
                header.classList.remove('bg-transparent', 'py-3');
                header.classList.add('bg-white', 'shadow-sm', 'py-2');

                if (logoWhite) logoWhite.classList.add('hidden');
                if (logoColor) logoColor.classList.remove('hidden');

                searchContainer.classList.remove('w-10', 'hover:w-full', 'focus-within:w-full', 'bg-black/20', 'hover:bg-white', 'focus-within:bg-white', 'border-white/20', 'hover:border-gray-200', 'cursor-pointer');
                searchContainer.classList.add('w-full', 'bg-gray-100', 'border-gray-200');
                searchContainer.removeAttribute('onclick');

                searchInput.classList.remove('opacity-0', 'group-hover:opacity-100', 'focus-within:opacity-100');
                searchInput.classList.add('opacity-100');

                searchBtn.classList.remove('text-white', 'group-hover:text-gray-600', 'group-focus-within:text-gray-600');
                searchBtn.classList.add('text-gray-600');
            } else {
                // TOP STATE
                header.classList.add('bg-transparent', 'py-3');
                header.classList.remove('bg-white', 'shadow-sm', 'py-2');

                if (logoWhite) logoWhite.classList.remove('hidden');
                if (logoColor) logoColor.classList.add('hidden');

                searchContainer.classList.add('w-10', 'hover:w-full', 'focus-within:w-full', 'bg-black/20', 'hover:bg-white', 'focus-within:bg-white', 'border-white/20', 'hover:border-gray-200', 'cursor-pointer');
                searchContainer.classList.remove('w-full', 'bg-gray-100', 'border-gray-200');
                searchContainer.setAttribute('onclick', "document.getElementById('header-search-input').focus()");

                searchInput.classList.add('opacity-0', 'group-hover:opacity-100', 'focus-within:opacity-100');
                searchInput.classList.remove('opacity-100');

                searchBtn.classList.add('text-white', 'group-hover:text-gray-600', 'group-focus-within:text-gray-600');
                searchBtn.classList.remove('text-gray-600');
            }
        }

        window.addEventListener('scroll', updateHeader);
        updateHeader(); // Run once on load
    });
</script>