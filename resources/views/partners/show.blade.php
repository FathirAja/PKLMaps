<x-layouts.app :title="$partner->name" :description="$partner->description" :og-image="$partner->logo ? asset('storage/' . $partner->logo) : asset('og-image.svg')">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <a href="{{ route('map') }}" class="inline-flex items-center gap-1.5 text-sm text-emerald-600 hover:text-emerald-700 font-medium">
                &larr; Kembali ke Peta Tempat
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center gap-6">
                @if($partner->logo)
                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-20 h-20 rounded-xl object-cover border border-slate-200 shrink-0">
                @else
                    <div class="w-20 h-20 rounded-xl bg-emerald-50 text-emerald-600 font-bold text-2xl flex items-center justify-center border border-emerald-100 shrink-0">
                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mb-2">
                        {{ $partner->category->name ?? 'Umum' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 truncate">{{ $partner->name }}</h1>
                    <p class="text-sm text-slate-500 mt-1 flex items-center gap-1.5">
                        <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $partner->address }}</span>
                    </p>
                </div>
                @if($partner->latitude && $partner->longitude)
                    <x-button as="a" :href="'https://www.google.com/maps/search/?api=1&query=' . $partner->latitude . ',' . $partner->longitude" target="_blank" size="sm" class="shrink-0">
                        Buka di Google Maps
                    </x-button>
                @endif
            </div>

            <div class="p-6 sm:p-8 space-y-8">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-3">Tentang Perusahaan / Instansi</h2>
                    <div class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">
                        {{ $partner->description }}
                    </div>
                </div>

                @if($partner->majors->isNotEmpty())
                    <div>
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-3">Relevansi Program Keahlian (Jurusan)</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($partner->majors as $major)
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200">
                                    <strong>{{ $major->code ? '[' . $major->code . ']' : '' }}</strong>
                                    <span>{{ $major->name }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-400 mb-3">Informasi Kontak</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <dt class="text-xs text-slate-400 mb-1">Telepon</dt>
                            <dd class="font-medium text-slate-800">{{ $partner->phone ?: 'Tidak tersedia' }}</dd>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <dt class="text-xs text-slate-400 mb-1">Email</dt>
                            <dd class="font-medium text-slate-800">
                                @if($partner->email)
                                    <a href="mailto:{{ $partner->email }}" class="text-emerald-600 hover:underline">{{ $partner->email }}</a>
                                @else
                                    Tidak tersedia
                                @endif
                            </dd>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <dt class="text-xs text-slate-400 mb-1">Website</dt>
                            <dd class="font-medium text-slate-800 truncate">
                                @if($partner->website)
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="text-emerald-600 hover:underline">{{ $partner->website }}</a>
                                @else
                                    Tidak tersedia
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
