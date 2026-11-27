<x-layouts.app title="Daftar Tempat PKL" description="Daftar lengkap perusahaan dan instansi tempat Praktik Kerja Lapangan sekolah.">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Daftar Tempat PKL</h1>
                <p class="text-sm text-slate-500">Daftar lengkap perusahaan dan instansi tempat sekolah.</p>
            </div>
            <x-button as="a" :href="route('map', request()->query())" size="sm">
                Lihat di Peta
            </x-button>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 shadow-sm">
            <form method="GET" action="{{ route('partners.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                <div>
                    <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Cari Tempat</label>
                    <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Nama, deskripsi, alamat..."
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Kategori</label>
                    <select id="category" name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="major" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Jurusan</label>
                    <select id="major" name="major" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua Jurusan</option>
                        @foreach($majors as $major)
                            <option value="{{ $major->id }}" {{ (string) $majorId === (string) $major->id ? 'selected' : '' }}>
                                {{ $major->code ? '[' . $major->code . '] ' : '' }}{{ $major->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Filter
                    </button>
                    @if($search || $categoryId || $majorId)
                        <a href="{{ route('partners.index') }}" class="px-3 py-2 text-sm font-medium rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if($partners->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($partners as $partner)
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between hover:border-emerald-300 transition">
                        <div>
                            <div class="flex items-start gap-4 mb-3">
                                @if($partner->logo)
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-sm flex items-center justify-center shrink-0 border border-emerald-100">
                                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <span class="inline-block text-xs font-semibold text-emerald-600 mb-0.5">
                                        {{ $partner->category->name ?? 'Umum' }}
                                    </span>
                                    <h3 class="text-base font-semibold text-slate-900 truncate">{{ $partner->name }}</h3>
                                </div>
                            </div>

                            <p class="text-sm text-slate-600 line-clamp-2 mb-3">{{ $partner->description }}</p>
                            <p class="text-xs text-slate-400 mb-4 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <span class="truncate">{{ $partner->address }}</span>
                            </p>

                            @if($partner->majors->isNotEmpty())
                                <div class="flex flex-wrap gap-1 mb-4">
                                    @foreach($partner->majors as $m)
                                        <span class="text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                            {{ $m->code ?: $m->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <a href="{{ route('partners.show', $partner->slug) }}" class="font-semibold text-emerald-600 hover:text-emerald-700">
                                Lihat Profil &rarr;
                            </a>
                            @if($partner->latitude && $partner->longitude)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $partner->latitude }},{{ $partner->longitude }}" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-slate-600">
                                    Google Maps
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state title="Tempat tidak ditemukan" description="Coba ubah kata kunci pencarian atau reset filter kategori & jurusan." class="bg-white rounded-xl border border-slate-200">
                @if($search || $categoryId || $majorId)
                    <a href="{{ route('partners.index') }}" class="inline-flex items-center px-4 py-2 text-xs font-medium rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 transition">
                        Reset Filter
                    </a>
                @endif
            </x-empty-state>
        @endif
    </div>
</x-layouts.app>
