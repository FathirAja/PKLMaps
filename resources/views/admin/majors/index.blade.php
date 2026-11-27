<x-layouts.admin header="Manajemen Jurusan">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.majors.index') }}" class="flex items-center gap-2 max-w-sm w-full">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari jurusan / kode..."
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <button type="submit" class="px-3.5 py-2 text-sm font-medium rounded-lg bg-slate-800 text-white hover:bg-slate-700 transition">
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.majors.index') }}" class="px-2.5 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
            @endif
        </form>

        <x-button as="a" :href="route('admin.majors.create')" size="sm">
            + Tambah Jurusan
        </x-button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3.5">Kode</th>
                    <th class="px-6 py-3.5">Nama Jurusan</th>
                    <th class="px-6 py-3.5">Tempat Terkait</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($majors as $major)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-semibold text-emerald-600">{{ $major->code ?: '-' }}</td>
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $major->name }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                {{ $major->partners_count }} tempat
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($major->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.majors.edit', $major) }}" class="text-xs font-medium text-emerald-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.majors.destroy', $major) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus jurusan ini? Relasi ke tempat akan dilepas.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada jurusan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($majors->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $majors->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
