<x-layouts.app title="Beranda" description="Sistem Informasi Pemetaan Tempat PKL sekolah. Jelajahi sebaran lokasi instansi dan perusahaan tempat PKL secara interaktif.">

    <!-- ================= HERO + PETA ================= -->
    <section class="bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-center">

                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        Sistem Informasi Pemetaan Tempat PKL
                    </span>
                    <h1 class="mt-4 text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-slate-900 leading-tight">
                        Temukan Tempat PKL dengan Lebih Mudah
                    </h1>
                    <p class="mt-4 text-base md:text-lg text-slate-600 max-w-xl leading-relaxed">
                        Temukan lokasi, bidang usaha, dan informasi tempat PKL sekolah melalui peta interaktif.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <x-button as="a" :href="route('map')" size="lg">
                            Lihat Peta Tempat
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </x-button>
                        <x-button as="a" :href="route('partners.index')" variant="outline" size="lg">
                            Daftar Tempat
                        </x-button>
                    </div>

                    <p class="mt-6 text-xs text-slate-500">
                        {{ $partnersCount }} tempat aktif &middot; {{ $categoriesCount }} kategori &middot; {{ $majorsCount }} jurusan
                    </p>
                </div>

                <!-- Peta preview -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    @if($mapMarkers->isNotEmpty())
                        <div id="home-map" class="w-full h-[320px] lg:h-[420px] z-10"></div>
                    @else
                        <div class="w-full h-[320px] lg:h-[420px] flex flex-col items-center justify-center text-center px-6">
                            <p class="text-sm font-medium text-slate-700">Belum ada tempat dengan titik koordinat.</p>
                            <p class="mt-1 text-xs text-slate-500">Data tempat akan tampil di sini setelah koordinat ditambahkan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ================= STATISTIK ================= -->
    <section class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <div class="flex items-center gap-4 p-5 bg-slate-50/70 rounded-xl border border-slate-200">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-lg bg-emerald-100 text-emerald-700 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-3xl font-bold text-slate-900 leading-none tracking-tight">{{ $partnersCount }}</p>
                        <p class="mt-1.5 text-xs font-medium uppercase tracking-wider text-slate-500">Tempat PKL</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-5 bg-slate-50/70 rounded-xl border border-slate-200">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-lg bg-emerald-100 text-emerald-700 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-3xl font-bold text-slate-900 leading-none tracking-tight">{{ $categoriesCount }}</p>
                        <p class="mt-1.5 text-xs font-medium uppercase tracking-wider text-slate-500">Kategori</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-5 bg-slate-50/70 rounded-xl border border-slate-200">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-lg bg-emerald-100 text-emerald-700 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-3xl font-bold text-slate-900 leading-none tracking-tight">{{ $majorsCount }}</p>
                        <p class="mt-1.5 text-xs font-medium uppercase tracking-wider text-slate-500">Jurusan</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= TEMPAT TERBARU ================= -->
    <section class="py-14 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold tracking-tight text-slate-900">Tempat Terbaru</h2>
                    <p class="mt-2 text-sm text-slate-600">Jelajahi beberapa tempat yang tersedia dalam sistem.</p>
                </div>
                <a href="{{ route('partners.index') }}" class="shrink-0 text-sm font-medium text-emerald-600 hover:text-emerald-700">
                    Lihat Semua Tempat &rarr;
                </a>
            </div>

            @if($latestPartners->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($latestPartners as $partner)
                        <a href="{{ route('partners.show', $partner->slug) }}"
                           class="group flex flex-col p-5 bg-white rounded-xl border border-slate-200 hover:border-emerald-300 hover:shadow-sm transition">
                            <div class="flex items-start gap-3">
                                @if($partner->logo)
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo {{ $partner->name }}" class="w-11 h-11 rounded-lg object-cover border border-slate-100 shrink-0">
                                @else
                                    <div class="w-11 h-11 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 border border-emerald-100">
                                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-600 truncate">
                                        {{ $partner->category->name ?? 'Umum' }}
                                    </span>
                                    <h3 class="text-sm font-semibold text-slate-900 leading-snug group-hover:text-emerald-700 transition line-clamp-2">
                                        {{ $partner->name }}
                                    </h3>
                                </div>
                            </div>

                            <p class="mt-3 text-xs text-slate-500 line-clamp-2 flex-1">{{ $partner->address }}</p>

                            <span class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-emerald-600">
                                Lihat Profil
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada data tempat aktif.</p>
            @endif
        </div>
    </section>

    @push('styles')
    <style>
        .pkl-marker-pin { background: transparent !important; border: none !important; }
        .partner-map-label {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 6px !important;
            padding: 2px 7px !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12) !important;
            white-space: nowrap !important;
        }
        .partner-map-label::before { border-top-color: #e2e8f0 !important; }
        #home-map .leaflet-control-attribution { font-size: 10px !important; }
    </style>
    @endpush

    @if($mapMarkers->isNotEmpty())
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const el = document.getElementById('home-map');
                if (!el || typeof window.L === 'undefined') return;

                const markers = {{ Illuminate\Support\Js::from($mapMarkers) }};

                const map = window.L.map(el, {
                    scrollWheelZoom: false,
                    zoomControl: true,
                }).setView([-7.7956, 110.3695], 11);

                window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
                }).addTo(map);

                const pinIcon = window.L.divIcon({
                    className: 'pkl-marker-pin',
                    html: `
                        <div style="width:28px;height:38px;filter:drop-shadow(0 3px 5px rgba(15,23,42,0.3));">
                            <svg viewBox="0 0 32 42" width="28" height="38" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 0C7.163 0 0 7.163 0 16C0 27.2 14.6 41.1 15.22 41.68C15.66 42.1 16.34 42.1 16.78 41.68C17.4 41.1 32 27.2 32 16C32 7.163 24.837 0 16 0Z" fill="#059669" stroke="#ffffff" stroke-width="2.5"/>
                                <circle cx="16" cy="15" r="5.5" fill="#ffffff"/>
                            </svg>
                        </div>
                    `,
                    iconSize: [28, 38],
                    iconAnchor: [14, 38],
                    popupAnchor: [0, -34]
                });

                const bounds = [];

                markers.forEach(function (item) {
                    if (typeof item.latitude !== 'number' || typeof item.longitude !== 'number') return;

                    window.L.marker([item.latitude, item.longitude], { icon: pinIcon })
                        .addTo(map)
                        .bindTooltip(item.name, { direction: 'top', offset: [0, -36], className: 'partner-map-label' })
                        .bindPopup(`<div style="min-width:170px;padding:2px 0;">
                            <strong style="font-size:12px;color:#0f172a;display:block;margin-bottom:6px;">${item.name}</strong>
                            <a href="${item.url}" style="font-size:11px;font-weight:600;color:#059669;text-decoration:none;">Lihat Profil &rarr;</a>
                        </div>`);

                    bounds.push([item.latitude, item.longitude]);
                });

                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [30, 30], maxZoom: 13 });
                }

                setTimeout(function () { map.invalidateSize(); }, 250);
            });
        </script>
        @endpush
    @endif

</x-layouts.app>
