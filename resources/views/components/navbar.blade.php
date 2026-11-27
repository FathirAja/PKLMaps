<header class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-emerald-600">
                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>PKLMaps</span>
                </a>
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('home') ? 'text-emerald-600 font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('map') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('map') ? 'text-emerald-600 font-semibold' : '' }}">Peta Tempat</a>
                    <a href="{{ route('partners.index') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('partners.*') ? 'text-emerald-600 font-semibold' : '' }}">Daftar Tempat</a>
                    <a href="{{ route('about') }}" class="hover:text-emerald-600 transition {{ request()->routeIs('about') ? 'text-emerald-600 font-semibold' : '' }}">Tentang</a>
                </nav>
            </div>

            @auth
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-slate-700 hover:text-emerald-600">Admin Panel</a>
                </div>
            @endauth

            <!-- Mobile Hamburger Button -->
            <div class="flex md:hidden items-center">
                <button type="button" id="mobile-menu-btn" aria-label="Toggle Navigation Menu" class="p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Container -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-100 py-3 space-y-1 text-sm font-medium text-slate-700">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-emerald-600 transition {{ request()->routeIs('home') ? 'text-emerald-600 font-semibold bg-emerald-50' : '' }}">Beranda</a>
            <a href="{{ route('map') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-emerald-600 transition {{ request()->routeIs('map') ? 'text-emerald-600 font-semibold bg-emerald-50' : '' }}">Peta Tempat</a>
            <a href="{{ route('partners.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-emerald-600 transition {{ request()->routeIs('partners.*') ? 'text-emerald-600 font-semibold bg-emerald-50' : '' }}">Daftar Tempat</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-emerald-600 transition {{ request()->routeIs('about') ? 'text-emerald-600 font-semibold bg-emerald-50' : '' }}">Tentang</a>
            @auth
                <div class="pt-2 border-t border-slate-100">
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-emerald-600 font-medium">Admin Panel</a>
                </div>
            @endauth
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                });
            }
        });
    </script>
</header>
