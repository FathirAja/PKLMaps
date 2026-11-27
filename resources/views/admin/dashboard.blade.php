<x-layouts.admin header="Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-card title="Total Tempat">
            <div class="text-3xl font-bold text-slate-800">{{ $partnersCount ?? 0 }}</div>
            <p class="text-xs text-slate-500 mt-1">Semua tempat terdaftar</p>
        </x-card>
        <x-card title="Tempat Aktif">
            <div class="text-3xl font-bold text-emerald-600">{{ $activePartnersCount ?? 0 }}</div>
            <p class="text-xs text-slate-500 mt-1">Tampil pada peta publik</p>
        </x-card>
        <x-card title="Kategori">
            <div class="text-3xl font-bold text-slate-800">{{ $categoriesCount ?? 0 }}</div>
            <p class="text-xs text-slate-500 mt-1">Sektor & bidang industri</p>
        </x-card>
        <x-card title="Jurusan">
            <div class="text-3xl font-bold text-slate-800">{{ $majorsCount ?? 0 }}</div>
            <p class="text-xs text-slate-500 mt-1">Program keahlian</p>
        </x-card>
    </div>

    <!-- Quick action & Recent Partners -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-card title="Tempat Terbaru">
                <div class="divide-y divide-slate-100">
                    @forelse($recentPartners as $partner)
                        <div class="py-3 flex items-center justify-between text-sm">
                            <div class="flex items-center gap-3">
                                @if($partner->logo)
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-8 h-8 rounded-lg object-cover border border-slate-200">
                                @else
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center border border-emerald-100">
                                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-semibold text-slate-900">{{ $partner->name }}</h4>
                                    <span class="text-xs text-slate-400">{{ $partner->category->name ?? 'Umum' }} &bull; {{ $partner->address }}</span>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('admin.partners.edit', $partner) }}" class="text-xs text-emerald-600 hover:underline">Edit</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-4 text-center">Belum ada tempat.</p>
                    @endforelse
                </div>
            </x-card>
        </div>

        <div>
            <x-card title="Aksi Cepat">
                <div class="space-y-2">
                    <x-button as="a" :href="route('admin.partners.create')" class="w-full justify-start">
                        + Tambah Tempat Baru
                    </x-button>
                    <x-button as="a" :href="route('admin.categories.create')" variant="outline" class="w-full justify-start">
                        + Tambah Kategori Baru
                    </x-button>
                    <x-button as="a" :href="route('admin.majors.create')" variant="outline" class="w-full justify-start">
                        + Tambah Jurusan Baru
                    </x-button>
                    <x-button as="a" :href="route('map')" target="_blank" variant="secondary" class="w-full justify-start">
                        Buka Peta Publik &rarr;
                    </x-button>
                </div>
            </x-card>
        </div>
    </div>
</x-layouts.admin>
