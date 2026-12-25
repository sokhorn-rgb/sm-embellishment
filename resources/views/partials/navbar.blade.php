{{-- Romantic Haute Couture & Atelier Navbar in Khmer --}}
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 {{ request()->routeIs('home') ? 'bg-transparent border-transparent text-white' : 'bg-white/95 dark:bg-[#14100c]/95 backdrop-blur-md border-b border-stone-200/60 dark:border-stone-800/80 shadow-xs text-stone-800 dark:text-stone-100' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">
            
            {{-- Brand Logo with Khmer Golden Emblem --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group min-w-0 flex-1 lg:flex-initial pr-2">
                <img src="{{ asset('images/logo.webp') }}" 
                     alt="ស្រីម៉ៅ មង្គល សម្អាងការ" 
                     class="h-8 sm:h-10 md:h-11 w-auto object-contain filter drop-shadow-[0_2px_4px_rgba(0,0,0,0.35)] transition-transform duration-300 group-hover:scale-105 shrink-0">
                <div class="flex flex-col min-w-0">
                    <span id="nav-brand-title" class="text-xs min-[380px]:text-sm sm:text-base lg:text-lg font-moulpali font-normal tracking-wide truncate transition-colors duration-300 {{ request()->routeIs('home') ? 'text-white group-hover:text-[#d4af37]' : 'text-stone-900 dark:text-stone-100 group-hover:text-[#b38728]' }}">
                        ស្រីម៉ៅ មង្គល សម្អាងការ
                    </span>
                </div>
            </a>

            {{-- Centered Editorial Navigation Links in Khmer (Desktop) --}}
            <div class="hidden lg:flex items-center gap-4 xl:gap-6">
                <a href="{{ route('home') }}" class="nav-link text-xs xl:text-[13px] font-moulpali font-normal tracking-wider transition-colors {{ request()->routeIs('home') ? 'text-[#d4af37]' : 'text-stone-600 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37]' }}">
                    ទំព័រដើម
                </a>
                <a href="{{ route('about') }}" class="nav-link text-xs xl:text-[13px] font-moulpali font-normal tracking-wider transition-colors {{ request()->routeIs('about') ? 'text-[#b38728]' : (request()->routeIs('home') ? 'text-white/90 hover:text-[#d4af37]' : 'text-stone-600 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37]') }}">
                    អំពីយើង
                </a>
                <a href="{{ route('services') }}" class="nav-link text-xs xl:text-[13px] font-moulpali font-normal tracking-wider transition-colors {{ request()->routeIs('services*') ? 'text-[#b38728]' : (request()->routeIs('home') ? 'text-white/90 hover:text-[#d4af37]' : 'text-stone-600 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37]') }}">
                    សេវាកម្ម
                </a>
                <a href="{{ route('portfolio') }}" class="nav-link text-xs xl:text-[13px] font-moulpali font-normal tracking-wider transition-colors {{ request()->routeIs('portfolio*') ? 'text-[#b38728]' : (request()->routeIs('home') ? 'text-white/90 hover:text-[#d4af37]' : 'text-stone-600 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37]') }}">
                    ស្នាដៃ
                </a>
                <a href="{{ route('gallery') }}" class="nav-link text-xs xl:text-[13px] font-moulpali font-normal tracking-wider transition-colors {{ request()->routeIs('gallery') ? 'text-[#b38728]' : (request()->routeIs('home') ? 'text-white/90 hover:text-[#d4af37]' : 'text-stone-600 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37]') }}">
                    វិចិត្រសាល
                </a>
                <a href="{{ route('blog') }}" class="nav-link text-xs xl:text-[13px] font-moulpali font-normal tracking-wider transition-colors {{ request()->routeIs('blog*') ? 'text-[#b38728]' : (request()->routeIs('home') ? 'text-white/90 hover:text-[#d4af37]' : 'text-stone-600 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37]') }}">
                    អត្ថបទ
                </a>
                <a href="{{ route('contact') }}" class="nav-link text-xs xl:text-[13px] font-moulpali font-normal tracking-wider transition-colors {{ request()->routeIs('contact') ? 'text-[#b38728]' : (request()->routeIs('home') ? 'text-white/90 hover:text-[#d4af37]' : 'text-stone-600 dark:text-stone-300 hover:text-[#b38728] dark:hover:text-[#d4af37]') }}">
                    ទំនាក់ទំនង
                </a>
            </div>

            {{-- Right Controls: Theme Toggle & Inquire CTA (Desktop) --}}
            <div class="hidden lg:flex items-center gap-3 shrink-0">
                {{-- Luxury Theme Toggle (Dark / Light) --}}
                <button id="theme-toggle-btn"
                        type="button"
                        aria-label="Toggle Dark / Light Mode"
                        title="ប្តូរទម្រង់ពណ៌ (Theme)"
                        class="relative w-9 h-9 rounded-full flex items-center justify-center transition-all duration-300 border border-[#b38728]/40 hover:border-[#b38728] bg-black/5 dark:bg-white/10 hover:bg-[#b38728]/15 dark:hover:bg-[#b38728]/25 text-[#b38728] dark:text-[#f3e5ab] shadow-xs cursor-pointer group">
                    {{-- Sun Icon (shown in dark mode) --}}
                    <svg class="w-4 h-4 hidden dark:block transition-transform duration-300 group-hover:rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    {{-- Moon Icon (shown in light mode) --}}
                    <svg class="w-4 h-4 block dark:hidden transition-transform duration-300 group-hover:-rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <a href="{{ route('contact') }}" class="btn-shimmer inline-flex items-center justify-center bg-[#b38728] hover:bg-[#996e1b] text-white px-5 py-2.5 rounded-full text-xs font-moulpali tracking-wider transition-all shadow-md hover:shadow-lg">
                    សាកសួរព័ត៌មាន
                </a>
            </div>

            {{-- Mobile Top Bar Controls --}}
            <div class="lg:hidden flex items-center gap-1.5 sm:gap-2 shrink-0">
                {{-- Mobile Theme Toggle Button in Top Bar --}}
                <button id="theme-toggle-btn-mobile-top"
                        type="button"
                        aria-label="Toggle Dark / Light Mode"
                        title="ប្តូរទម្រង់ពណ៌"
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center border border-[#b38728]/40 bg-black/5 dark:bg-white/10 hover:bg-[#b38728]/15 text-[#b38728] dark:text-[#f3e5ab] cursor-pointer transition-all">
                    <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                {{-- Mobile Hamburger / Close Toggle Button --}}
                <button id="mobile-menu-btn"
                        type="button"
                        aria-label="បើកម៉ឺនុយ"
                        aria-expanded="false"
                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center transition-all duration-300 border border-[#b38728]/40 bg-black/5 dark:bg-white/10 hover:border-[#b38728] text-stone-800 dark:text-stone-100 cursor-pointer">
                    {{-- Hamburger 3-line Icon --}}
                    <svg id="hamburger-icon" class="w-4 h-4 sm:w-5 sm:h-5 block transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    {{-- Close X Icon --}}
                    <svg id="close-icon" class="w-4 h-4 sm:w-5 sm:h-5 hidden transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Full Dropdown Menu (Positioned cleanly across full navbar width) --}}
    <div id="mobile-menu" class="hidden lg:hidden border-t border-[#e8ddcb]/70 dark:border-stone-800/80 bg-white/98 dark:bg-[#14100c]/98 backdrop-blur-2xl text-stone-800 dark:text-stone-100 shadow-2xl transition-all duration-300 max-h-[calc(100dvh-4.5rem)] overflow-y-auto overscroll-contain">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 space-y-1">
            <a href="{{ route('home') }}" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-moulpali font-normal tracking-wide transition-colors {{ request()->routeIs('home') ? 'bg-[#b38728]/15 text-[#b38728] border-l-4 border-[#b38728]' : 'text-stone-700 dark:text-stone-200 hover:bg-[#b38728]/10 hover:text-[#b38728]' }}">
                <span>ទំព័រដើម</span>
                <span class="text-xs text-[#b38728]">›</span>
            </a>
            <a href="{{ route('about') }}" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-moulpali font-normal tracking-wide transition-colors {{ request()->routeIs('about') ? 'bg-[#b38728]/15 text-[#b38728] border-l-4 border-[#b38728]' : 'text-stone-700 dark:text-stone-200 hover:bg-[#b38728]/10 hover:text-[#b38728]' }}">
                <span>អំពីយើង</span>
                <span class="text-xs text-[#b38728]">›</span>
            </a>
            <a href="{{ route('services') }}" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-moulpali font-normal tracking-wide transition-colors {{ request()->routeIs('services*') ? 'bg-[#b38728]/15 text-[#b38728] border-l-4 border-[#b38728]' : 'text-stone-700 dark:text-stone-200 hover:bg-[#b38728]/10 hover:text-[#b38728]' }}">
                <span>សេវាកម្ម</span>
                <span class="text-xs text-[#b38728]">›</span>
            </a>
            <a href="{{ route('portfolio') }}" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-moulpali font-normal tracking-wide transition-colors {{ request()->routeIs('portfolio*') ? 'bg-[#b38728]/15 text-[#b38728] border-l-4 border-[#b38728]' : 'text-stone-700 dark:text-stone-200 hover:bg-[#b38728]/10 hover:text-[#b38728]' }}">
                <span>ស្នាដៃ</span>
                <span class="text-xs text-[#b38728]">›</span>
            </a>
            <a href="{{ route('gallery') }}" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-moulpali font-normal tracking-wide transition-colors {{ request()->routeIs('gallery') ? 'bg-[#b38728]/15 text-[#b38728] border-l-4 border-[#b38728]' : 'text-stone-700 dark:text-stone-200 hover:bg-[#b38728]/10 hover:text-[#b38728]' }}">
                <span>វិចិត្រសាល</span>
                <span class="text-xs text-[#b38728]">›</span>
            </a>
            <a href="{{ route('blog') }}" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-moulpali font-normal tracking-wide transition-colors {{ request()->routeIs('blog*') ? 'bg-[#b38728]/15 text-[#b38728] border-l-4 border-[#b38728]' : 'text-stone-700 dark:text-stone-200 hover:bg-[#b38728]/10 hover:text-[#b38728]' }}">
                <span>អត្ថបទ</span>
                <span class="text-xs text-[#b38728]">›</span>
            </a>
            <a href="{{ route('contact') }}" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-moulpali font-normal tracking-wide transition-colors {{ request()->routeIs('contact') ? 'bg-[#b38728]/15 text-[#b38728] border-l-4 border-[#b38728]' : 'text-stone-700 dark:text-stone-200 hover:bg-[#b38728]/10 hover:text-[#b38728]' }}">
                <span>ទំនាក់ទំនង</span>
                <span class="text-xs text-[#b38728]">›</span>
            </a>

            {{-- Mobile Theme Toggle Row --}}
            <div class="flex items-center justify-between px-3.5 py-3 border-t border-stone-200/60 dark:border-stone-800/80 mt-2">
                <span class="text-xs font-sans text-stone-600 dark:text-stone-300 font-medium">ទម្រង់ពណ៌ (Theme)</span>
                <button id="theme-toggle-btn-mobile" type="button" class="px-3 py-1.5 rounded-full text-xs font-sans font-semibold border border-[#b38728]/40 text-[#b38728] dark:text-[#f3e5ab] bg-[#b38728]/10 flex items-center gap-1.5 cursor-pointer hover:bg-[#b38728]/20 transition-colors">
                    <span class="hidden dark:inline">☀️ ពន្លឺ (Light)</span>
                    <span class="inline dark:hidden">🌙 ងងឹត (Dark)</span>
                </button>
            </div>

            {{-- Full-width Action CTA --}}
            <div class="pt-2">
                <a href="{{ route('contact') }}" class="btn-shimmer block w-full text-center bg-[#b38728] hover:bg-[#996e1b] text-white py-3 rounded-full text-xs sm:text-sm font-moulpali tracking-wider shadow-md transition-all">
                    សាកសួរព័ត៌មានឥឡូវនេះ
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- Spacer for non-home pages so content is not hidden beneath fixed navbar --}}
@if(!request()->routeIs('home'))
    <div class="h-16 sm:h-20"></div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isHome = @json(request()->routeIs('home'));
        const nav = document.getElementById('navbar');
        const navBrandTitle = document.getElementById('nav-brand-title');
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');
        const mobileMenu = document.getElementById('mobile-menu');
        const links = document.querySelectorAll('.nav-link');
        let isMenuOpen = false;

        function updateNavbarStyles() {
            const isScrolled = window.scrollY > 20;
            const isSolid = isScrolled || !isHome || isMenuOpen;

            if (isSolid) {
                nav.classList.add('bg-white/95', 'dark:bg-[#14100c]/95', 'backdrop-blur-md', 'border-b', 'border-stone-200/60', 'dark:border-stone-800/80', 'shadow-xs');
                nav.classList.remove('bg-transparent', 'border-transparent');
                
                if (navBrandTitle) {
                    navBrandTitle.classList.add('text-stone-900', 'dark:text-stone-100');
                    navBrandTitle.classList.remove('text-white');
                }
                if (mobileBtn) {
                    mobileBtn.classList.add('text-stone-800', 'dark:text-stone-100');
                    mobileBtn.classList.remove('text-white');
                }
                links.forEach(link => {
                    if (link.getAttribute('href') === @json(route('home')) && isHome) {
                        link.classList.add('text-[#b38728]');
                        link.classList.remove('text-[#d4af37]');
                    } else if (!link.classList.contains('font-bold')) {
                        link.classList.add('text-stone-600', 'dark:text-stone-300');
                        link.classList.remove('text-white/90');
                    }
                });
            } else {
                // Top of home: transparent
                nav.classList.remove('bg-white/95', 'dark:bg-[#14100c]/95', 'backdrop-blur-md', 'border-b', 'border-stone-200/60', 'dark:border-stone-800/80', 'shadow-xs');
                nav.classList.add('bg-transparent', 'border-transparent');
                
                if (navBrandTitle) {
                    navBrandTitle.classList.remove('text-stone-900', 'dark:text-stone-100');
                    navBrandTitle.classList.add('text-white');
                }
                if (mobileBtn) {
                    mobileBtn.classList.remove('text-stone-800', 'dark:text-stone-100');
                    mobileBtn.classList.add('text-white');
                }
                links.forEach(link => {
                    if (link.getAttribute('href') === @json(route('home')) && isHome) {
                        link.classList.remove('text-[#b38728]');
                        link.classList.add('text-[#d4af37]');
                    } else if (!link.classList.contains('font-bold')) {
                        link.classList.remove('text-stone-600', 'dark:text-stone-300');
                        link.classList.add('text-white/90');
                    }
                });
            }
        }

        function closeMenu() {
            if (!isMenuOpen) return;
            isMenuOpen = false;
            if (mobileMenu) mobileMenu.classList.add('hidden');
            if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
            if (hamburgerIcon) hamburgerIcon.classList.remove('hidden');
            if (closeIcon) closeIcon.classList.add('hidden');
            updateNavbarStyles();
        }

        function toggleMenu() {
            isMenuOpen = !isMenuOpen;
            if (mobileMenu) mobileMenu.classList.toggle('hidden', !isMenuOpen);
            if (mobileBtn) mobileBtn.setAttribute('aria-expanded', isMenuOpen ? 'true' : 'false');
            if (hamburgerIcon) hamburgerIcon.classList.toggle('hidden', isMenuOpen);
            if (closeIcon) closeIcon.classList.toggle('hidden', !isMenuOpen);
            updateNavbarStyles();
        }

        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                toggleMenu();
            });

            // Close on link click
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', closeMenu);
            });

            // Close on tap outside
            document.addEventListener('click', function (e) {
                if (isMenuOpen && !nav.contains(e.target)) {
                    closeMenu();
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeMenu();
                }
            });

            // Auto-close on resize to desktop (lg = 1024px)
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024 && isMenuOpen) {
                    closeMenu();
                }
            });
        }

        window.addEventListener('scroll', updateNavbarStyles, { passive: true });
        updateNavbarStyles();
    });
</script>
