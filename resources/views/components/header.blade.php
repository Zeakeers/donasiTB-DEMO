@php
    $isHome = request()->is('/');
@endphp

<header id="main-header"
    class="fixed top-0 w-full max-w-md mx-auto z-50 px-4 transition-colors duration-300 {{ $isHome ? 'bg-transparent py-3' : 'bg-white shadow-sm py-2' }}">
    <div class="flex items-center justify-between gap-3">
        <!-- Logo -->
        <div class="shrink-0 flex items-center h-10 w-[140px] relative transition-colors duration-300">
            <img id="header-logo" src="{{ $isHome ? asset('images/logo/Teman Baik Logo OK Horizontal White-01.png') : asset('images/logo/Teman Baik Logo OK Horizontal Original-01-01.png') }}"
                alt="Teman Baik Logo" class="absolute left-0 top-1/2 -translate-y-1/2 h-[92px] w-auto max-w-none pointer-events-none">
        </div>

        <!-- Right Side: Expandable Search Bar -->
        <div class="flex items-center justify-end flex-1 h-10 w-full overflow-hidden">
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
        if (!isHome) return; // Only apply scroll effects on the home page

        const header = document.getElementById('main-header');
        const headerLogo = document.getElementById('header-logo');

        const searchContainer = document.getElementById('search-container');
        const searchInput = document.getElementById('header-search-input');
        const searchBtn = document.getElementById('header-search-btn');

        let isScrolled = false;

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                if (!isScrolled) {
                    isScrolled = true;
                    // Scrolled state (White background, original colors)
                    header.classList.remove('bg-transparent', 'py-3');
                    header.classList.add('bg-white', 'shadow-sm', 'py-2');

                    headerLogo.src = "{{ asset('images/logo/Teman Baik Logo OK Horizontal Original-01-01.png') }}";

                    // Keep search bar expanded and static when scrolled
                    searchContainer.classList.remove('w-10', 'hover:w-full', 'focus-within:w-full', 'bg-black/20', 'hover:bg-white', 'focus-within:bg-white', 'border-white/20', 'hover:border-gray-200', 'cursor-pointer');
                    searchContainer.classList.add('w-full', 'bg-gray-100', 'border-gray-200');
                    searchContainer.removeAttribute('onclick'); // prevent redundant focus calls

                    searchInput.classList.remove('opacity-0', 'group-hover:opacity-100', 'focus-within:opacity-100');
                    searchInput.classList.add('opacity-100');

                    searchBtn.classList.remove('text-white', 'group-hover:text-gray-600', 'group-focus-within:text-gray-600');
                    searchBtn.classList.add('text-gray-600');
                }
            } else {
                if (isScrolled || window.scrollY === 0) {
                    if (isScrolled) {
                        isScrolled = false;
                        // Force collapse by dropping focus when scrolling back to top
                        searchInput.blur();
                    }

                    // Initial state (Transparent background, expandable search)
                    header.classList.add('bg-transparent', 'py-3');
                    header.classList.remove('bg-white', 'shadow-sm', 'py-2');

                    headerLogo.src = "{{ asset('images/logo/Teman Baik Logo OK Horizontal White-01.png') }}";

                    // Allow search bar to shrink and expand on hover & focus
                    searchContainer.classList.add('w-10', 'hover:w-full', 'focus-within:w-full', 'bg-black/20', 'hover:bg-white', 'focus-within:bg-white', 'border-white/20', 'hover:border-gray-200', 'cursor-pointer');
                    searchContainer.classList.remove('w-full', 'bg-gray-100', 'border-gray-200');
                    searchContainer.setAttribute('onclick', "document.getElementById('header-search-input').focus()");

                    searchInput.classList.add('opacity-0', 'group-hover:opacity-100', 'focus-within:opacity-100');
                    searchInput.classList.remove('opacity-100');

                    searchBtn.classList.add('text-white', 'group-hover:text-gray-600', 'group-focus-within:text-gray-600');
                    searchBtn.classList.remove('text-gray-600');
                }
            }
        });

        // Ensure initial rendering is correctly attached.
        window.dispatchEvent(new Event('scroll'));
    });
</script>