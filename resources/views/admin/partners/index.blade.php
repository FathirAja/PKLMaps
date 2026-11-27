<x-layouts.admin header="Manajemen Tempat PKL">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.partners.index') }}" class="flex flex-wrap items-center gap-2 max-w-xl w-full">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, alamat, deskripsi..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 flex-1 min-w-[200px]">
            <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-3.5 py-2 text-sm font-medium rounded-lg bg-slate-800 text-white hover:bg-slate-700 transition">
                Cari
            </button>
            @if($search || $categoryId)
                <a href="{{ route('admin.partners.index') }}" class="px-2.5 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>

        <x-button as="a" :href="route('admin.partners.create')" size="sm">
            + Tambah Tempat
        </x-button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5">Tempat</th>
                    <th class="px-6 py-3.5">Kategori</th>
                    <th class="px-6 py-3.5">Alamat & Koordinat</th>
                    <th class="px-6 py-3.5">Jurusan</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($partners as $partner)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($partner->logo)
                                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 border border-emerald-100">
                                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-900 truncate">{{ $partner->name }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ $partner->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700">
                                {{ $partner->category->name ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-xs text-slate-700 line-clamp-1 max-w-xs">{{ $partner->address }}</div>
                            <div class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $partner->latitude }}, {{ $partner->longitude }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1 max-w-xs">
                                @forelse($partner->majors as $major)
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-medium border border-emerald-100">
                                        {{ $major->code ?: $major->name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400">-</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($partner->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('partners.show', $partner->slug) }}" target="_blank" class="text-xs font-medium text-slate-500 hover:underline">Preview</a>
                            <a href="{{ route('admin.partners.edit', $partner) }}" class="text-xs font-medium text-emerald-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus partner ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada data tempat PKL.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($partners->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $partners->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
