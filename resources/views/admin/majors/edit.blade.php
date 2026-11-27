<x-layouts.admin header="Edit Jurusan">
    <div class="max-w-2xl">
        <div class="mb-4">
            <a href="{{ route('admin.majors.index') }}" class="text-xs font-medium text-emerald-600 hover:underline">&larr; Kembali</a>
        </div>

        <x-card title="Edit Jurusan: {{ $major->name }}">
            <form method="POST" action="{{ route('admin.majors.update', $major) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Jurusan <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $major->name) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-sm font-medium text-slate-700 mb-1">Kode Jurusan</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $major->code) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('description') border-red-500 @enderror">{{ old('description', $major->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $major->is_active) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <label for="is_active" class="ml-2 text-sm text-slate-700">Status Aktif</label>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <x-button type="submit">Perbarui Jurusan</x-button>
                    <x-button as="a" :href="route('admin.majors.index')" variant="secondary">Batal</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.admin>
