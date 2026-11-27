<x-layouts.app title="Peta Tempat PKL" description="Peta interaktif persebaran tempat PKL. Filter berdasarkan jurusan kompetensi keahlian dan kategori industri." :no-footer="true">
    @php
        $queryWithoutCategory = request()->except('category');
        $queryWithoutMajor = request()->except('major');
    @endphp

    <div class="lg:flex lg:h-[calc(100vh-4rem)] lg:overflow-hidden bg-white">

        <!-- ================= MAP ================= -->
        <div class="relative order-1 lg:order-2 flex-1 lg:h-full">
            <div id="map" class="h-[52vh] lg:h-full w-full z-10"></div>

            <!-- Floating summary pill -->
            <div class="absolute top-4 left-1/2 -translate-x-1/2 z-20 pointer-events-none">
                <div class="flex items-center gap-3 bg-white rounded-xl shadow-md border border-slate-200 px-4 py-2">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                    <div class="leading-tight">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Titik Lokasi</p>
                        <p class="text-sm font-bold text-slate-900">{{ $markers->count() }} Tempat Terpetakan</p>
                    </div>
                </div>
            </div>

            <!-- Reset view -->
            <button type="button" onclick="fitAllMarkers()" title="Tampilkan semua tempat"
                    class="absolute bottom-6 right-4 z-20 inline-flex items-center gap-1.5 px-3 py-2 bg-white rounded-lg shadow-md border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                </svg>
                Semua
            </button>
        </div>

        <!-- ================= SIDEBAR ================= -->
        <aside class="order-2 lg:order-1 lg:w-[380px] lg:shrink-0 lg:h-full lg:overflow-y-auto border-t lg:border-t-0 lg:border-r border-slate-200 bg-white flex flex-col">

            <div class="px-4 pt-4 pb-3 border-b border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <h1 class="text-[11px] font-bold uppercase tracking-widest text-slate-500 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        Direktori Tempat PKL
                    </h1>
                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                    </span>
                </div>

                <form method="GET" action="{{ route('map') }}" class="space-y-2.5">
                    <div class="relative">
                        <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari tempat, alamat..."
                               aria-label="Cari tempat"
                               class="w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>

                    @if($majorId)
                        <input type="hidden" name="major" value="{{ $majorId }}">
                    @endif

                    <!-- Category chips -->
                    <div class="flex gap-1.5 overflow-x-auto pb-1 -mx-1 px-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        <a href="{{ route('map', $queryWithoutCategory) }}"
                           class="shrink-0 px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ !$categoryId ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                            Semua
                        </a>
                        @foreach($categories as $category)
                            <a href="{{ route('map', array_merge($queryWithoutCategory, ['category' => $category->id])) }}"
                               class="shrink-0 px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ (string) $categoryId === (string) $category->id ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        <label for="major" class="sr-only">Jurusan</label>
                        <select id="major" name="major" onchange="this.form.submit()"
                                class="flex-1 min-w-0 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700 focus:bg-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="">Semua Jurusan</option>
                            @foreach($majors as $major)
                                <option value="{{ $major->id }}" {{ (string) $majorId === (string) $major->id ? 'selected' : '' }}>
                                    {{ $major->code ?: $major->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg bg-emerald-50 text-[11px] font-semibold text-emerald-700" title="Hanya tempat aktif yang ditampilkan">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tempat Aktif
                        </span>
                    </div>
                </form>

                <div class="flex items-center justify-between mt-3 text-xs">
                    <p class="text-slate-600">
                        <span class="font-bold text-slate-900">{{ $partners->count() }}</span> Tempat Terverifikasi
                    </p>
                    <a href="{{ route('partners.index', request()->query()) }}" class="font-medium text-emerald-600 hover:text-emerald-700">
                        Daftar Lengkap &rarr;
                    </a>
                </div>
            </div>

            <!-- Partner cards -->
            <div class="p-3 space-y-2.5">
                @forelse($partners as $partner)
                    <div data-partner-card="{{ $partner->id }}"
                         onclick="focusPartner({{ $partner->id }})"
                         class="group p-3 rounded-xl border border-slate-200 bg-white hover:border-emerald-300 hover:shadow-sm transition cursor-pointer">
                        <div class="flex items-start gap-2.5">
                            @if($partner->logo)
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-9 h-9 rounded-lg object-cover border border-slate-100 shrink-0">
                            @else
                                <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 font-bold text-[10px] flex items-center justify-center shrink-0 border border-slate-200">
                                    {{ strtoupper(substr($partner->name, 0, 2)) }}
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400 truncate">
                                    {{ $partner->category->name ?? 'Umum' }}
                                </span>
                                <h3 class="text-sm font-semibold text-slate-900 leading-tight group-hover:text-emerald-700 truncate">
                                    {{ $partner->name }}
                                </h3>
                            </div>
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-1.5 shrink-0" title="Tempat aktif"></span>
                        </div>

                        <p class="flex items-start gap-1 text-[11px] text-slate-500 mt-1.5 line-clamp-1">
                            <svg class="w-3 h-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $partner->address }}
                        </p>

                        <div class="flex items-center justify-between gap-2 mt-2">
                            <div class="flex flex-wrap gap-1 min-w-0">
                                @foreach($partner->majors->take(3) as $m)
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">
                                        {{ $m->code ?: $m->name }}
                                    </span>
                                @endforeach
                                @if($partner->majors->count() > 3)
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-400">
                                        +{{ $partner->majors->count() - 3 }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('partners.show', $partner->slug) }}" onclick="event.stopPropagation()"
                               class="shrink-0 text-[11px] font-semibold text-emerald-600 hover:text-emerald-700">
                                Lihat Profil &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Tempat tidak ditemukan" description="Coba ubah kata kunci atau reset filter." class="bg-white rounded-xl border border-slate-200">
                        @if($search || $categoryId || $majorId)
                            <a href="{{ route('map') }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition">
                                Reset Filter
                            </a>
                        @endif
                    </x-empty-state>
                @endforelse
            </div>
        </aside>
    </div>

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
            line-height: 1.3 !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12) !important;
            white-space: nowrap !important;
            max-width: 160px !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .partner-map-label::before { border-top-color: #e2e8f0 !important; }

        .leaflet-popup-content-wrapper {
            border-radius: 14px !important;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18) !important;
            padding: 0 !important;
            overflow: hidden;
        }
        .leaflet-popup-content { margin: 0 !important; width: auto !important; }
        .leaflet-popup-tip { box-shadow: none !important; }
        .leaflet-container a.leaflet-popup-close-button {
            top: 8px !important; right: 8px !important;
            width: 22px !important; height: 22px !important;
            color: #94a3b8 !important; font-size: 16px !important;
            line-height: 22px !important; border-radius: 6px !important;
        }
        .leaflet-container a.leaflet-popup-close-button:hover { background: #f1f5f9 !important; color: #0f172a !important; }
        .leaflet-control-zoom a { color: #334155 !important; }
        .leaflet-control-attribution { font-size: 10px !important; }

        [data-partner-card].is-active {
            border-color: #34d399 !important;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
            background: #f0fdf4;
        }

        @media (max-width: 640px) {
            .partner-map-label { max-width: 120px !important; font-size: 10px !important; padding: 1px 5px !important; }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        const markerData = {{ Illuminate\Support\Js::from($markers) }};
        const partnerMarkers = {};
        let mapInstance = null;
        let markerBounds = null;
        let activeCardId = null;

        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.L === 'undefined') return;

            mapInstance = window.L.map('map', {
                zoomControl: false,
                scrollWheelZoom: true,
            }).setView([-7.7956, 110.3695], 11);

            window.L.control.zoom({ position: 'topright' }).addTo(mapInstance);

            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
            }).addTo(mapInstance);

            const customPinIcon = window.L.divIcon({
                className: 'pkl-marker-pin',
                html: `
                    <div style="position: relative; width: 30px; height: 40px; display: flex; align-items: center; justify-content: center; filter: drop-shadow(0 3px 6px rgba(15,23,42,0.35)); cursor: pointer;">
                        <svg viewBox="0 0 32 42" width="30" height="40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 0C7.163 0 0 7.163 0 16C0 27.2 14.6 41.1 15.22 41.68C15.66 42.1 16.34 42.1 16.78 41.68C17.4 41.1 32 27.2 32 16C32 7.163 24.837 0 16 0Z" fill="#059669" stroke="#ffffff" stroke-width="2.5"/>
                            <circle cx="16" cy="15" r="5.5" fill="#ffffff"/>
                        </svg>
                    </div>
                `,
                iconSize: [30, 40],
                iconAnchor: [15, 40],
                popupAnchor: [0, -36]
            });

            const bounds = [];

            markerData.forEach(function (item) {
                if (typeof item.latitude !== 'number' || typeof item.longitude !== 'number' || isNaN(item.latitude) || isNaN(item.longitude)) {
                    return;
                }

                const logoHtml = item.logo
                    ? `<img src="${item.logo}" alt="${item.name}" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">`
                    : `<div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 font-bold text-[11px] flex items-center justify-center shrink-0 border border-slate-200">${item.name.substring(0, 2).toUpperCase()}</div>`;

                const majorsHtml = (item.majors || []).length
                    ? `<div class="flex flex-wrap gap-1 mb-3">${item.majors.slice(0, 4).map(m => `<span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">${m}</span>`).join('')}</div>`
                    : '';

                const popupContent = `
                    <div class="w-[260px] p-4 text-slate-800">
                        <div class="flex items-start gap-2.5 pr-6">
                            ${logoHtml}
                            <div class="flex-1 min-w-0">
                                <span class="text-[9px] font-semibold text-slate-400 uppercase tracking-wider block truncate">${item.category}</span>
                                <h4 class="font-bold text-sm leading-tight text-slate-900">${item.name}</h4>
                            </div>
                        </div>
                        <p class="flex items-start gap-1 text-[11px] text-slate-500 mt-2 mb-2.5 leading-snug">
                            <svg class="w-3 h-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            ${item.address}
                        </p>
                        ${majorsHtml}
                        <a href="${item.profile_url}"
                           class="flex items-center justify-center gap-1.5 w-full px-3 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                            Lihat Profil Lengkap
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                `;

                const marker = window.L.marker([item.latitude, item.longitude], { icon: customPinIcon })
                    .addTo(mapInstance)
                    .bindTooltip(item.name, {
                        permanent: true,
                        direction: 'top',
                        offset: [0, -40],
                        className: 'partner-map-label'
                    })
                    .bindPopup(popupContent, { maxWidth: 300 });

                marker.on('click', function () { setActiveCard(item.id); });

                partnerMarkers[item.id] = marker;
                bounds.push([item.latitude, item.longitude]);
            });

            markerBounds = bounds;

            if (bounds.length > 0) {
                mapInstance.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
            }
        });

        function fitAllMarkers() {
            if (mapInstance && markerBounds && markerBounds.length > 0) {
                mapInstance.fitBounds(markerBounds, { padding: [40, 40], maxZoom: 15 });
            }
        }

        function setActiveCard(id) {
            if (activeCardId !== null) {
                const prev = document.querySelector(`[data-partner-card="${activeCardId}"]`);
                if (prev) prev.classList.remove('is-active');
            }
            const card = document.querySelector(`[data-partner-card="${id}"]`);
            if (card) {
                card.classList.add('is-active');
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
            activeCardId = id;
        }

        function focusPartner(id) {
            const marker = partnerMarkers[id];
            if (marker && mapInstance) {
                setActiveCard(id);
                mapInstance.setView(marker.getLatLng(), 15, { animate: true });
                marker.openPopup();
                if (window.innerWidth >= 1024) {
                    document.getElementById('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        }
    </script>
    @endpush
</x-layouts.app>
