<footer class="bg-slate-900 text-slate-300 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Brand + description -->
            <div class="sm:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-bold text-lg text-white">
                    <svg class="w-6 h-6 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    PKLMaps
                </a>
                <p class="mt-3 text-sm leading-relaxed text-slate-400 max-w-md">
                    Sistem informasi pemetaan Tempat PKL. Temukan lokasi, profil,
                    dan jurusan yang sesuai untuk setiap perusahaan dan instansi.
                </p>
            </div>

            <!-- Navigasi -->
            <div>
                <h2 class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">Navigasi</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition">Beranda</a></li>
                    <li><a href="{{ route('map') }}" class="hover:text-emerald-400 transition">Peta Tempat</a></li>
                    <li><a href="{{ route('partners.index') }}" class="hover:text-emerald-400 transition">Daftar Tempat</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-emerald-400 transition">Tentang</a></li>
                </ul>
            </div>

        </div>

        <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} PKLMaps — Sistem Informasi Pemetaan Tempat PKL.</p>
            <p>Peta &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer" class="hover:text-slate-300 transition">OpenStreetMap</a> contributors</p>
        </div>
    </div>
</footer>
