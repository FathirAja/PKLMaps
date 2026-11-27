<x-layouts.admin header="Edit Tempat PKL">
    <div class="max-w-6xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('admin.partners.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Daftar Tempat</span>
            </a>
        </div>

        <form method="POST" action="{{ route('admin.partners.update', $partner) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- ================= KOLOM KIRI: DATA TEMPAT ================= -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 border-b border-slate-100 pb-3">
                            Informasi Utama
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                    Nama Tempat / Instansi <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name', $partner->name) }}" required
                                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                    Kategori Industri
                                </label>
                                <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('category_id') border-red-500 @enderror">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ (string) old('category_id', $partner->category_id) === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="logo" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                    Logo / Foto Tempat
                                </label>
                                <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp,image/svg+xml"
                                       class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                <p class="text-[11px] text-slate-400 mt-1">JPG, PNG, WEBP, SVG (maks 2MB)</p>
                                @error('logo')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        @if($partner->logo)
                            <div class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 bg-slate-50 w-fit">
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded object-cover border border-slate-200">
                                <span class="text-xs text-slate-500">Logo saat ini. Unggah file baru untuk mengganti.</span>
                            </div>
                        @endif

                        <div>
                            <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                Deskripsi Kegiatan PKL <span class="text-red-500">*</span>
                            </label>
                            <textarea id="description" name="description" rows="3" required
                                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('description') border-red-500 @enderror">{{ old('description', $partner->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea id="address" name="address" rows="2" required
                                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('address') border-red-500 @enderror">{{ old('address', $partner->address) }}</textarea>
                            @error('address')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Kontak & Media -->
                    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 border-b border-slate-100 pb-3">
                            Kontak & Tautan
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="phone" class="block text-xs font-medium text-slate-600 mb-1">Telepon / WA</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $partner->phone) }}"
                                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('phone') border-red-500 @enderror">
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $partner->email) }}"
                                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="website" class="block text-xs font-medium text-slate-600 mb-1">Website URL</label>
                                <input type="url" id="website" name="website" value="{{ old('website', $partner->website) }}"
                                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 @error('website') border-red-500 @enderror">
                                @error('website')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Jurusan & Status -->
                    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 border-b border-slate-100 pb-3">
                            Kesesuaian Jurusan & Status
                        </h3>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-2">
                                Jurusan yang Relevan
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 rounded-lg border border-slate-200 bg-slate-50 max-h-44 overflow-y-auto">
                                @foreach($majors as $major)
                                    <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer hover:text-emerald-700">
                                        <input type="checkbox" name="majors[]" value="{{ $major->id }}"
                                               {{ in_array($major->id, old('majors', $selectedMajors)) ? 'checked' : '' }}
                                               class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                        <span>{{ $major->code ? '[' . $major->code . '] ' : '' }}{{ $major->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('majors')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $partner->is_active) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span class="text-sm text-slate-800 font-medium">Aktifkan Tempat (tampil di peta dan direktori publik)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- ================= KOLOM KANAN: TITIK KOORDINAT (MAPS) ================= -->
                <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-6">
                    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Titik Koordinat Peta
                            </h3>
                            <span class="text-[11px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Interaktif</span>
                        </div>

                        <p class="text-xs text-slate-500 mb-3">
                            Klik pada peta atau geser pin marker untuk mengubah posisi akurat kantor/tempat PKL.
                        </p>

                        <div id="picker-map" class="w-full h-80 rounded-xl border border-slate-300 mb-4 bg-slate-100 shadow-inner overflow-hidden"></div>

                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <label for="latitude" class="block text-xs font-semibold text-slate-600 mb-1">
                                    Latitude <span class="text-red-500">*</span>
                                </label>
                                <input type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude', $partner->latitude) }}" required
                                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 font-mono @error('latitude') border-red-500 @enderror">
                                @error('latitude')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="longitude" class="block text-xs font-semibold text-slate-600 mb-1">
                                    Longitude <span class="text-red-500">*</span>
                                </label>
                                <input type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude', $partner->longitude) }}" required
                                       class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 font-mono @error('longitude') border-red-500 @enderror">
                                @error('longitude')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-400">
                            Angka koordinat otomatis terisi saat marker digeser atau peta diklik.
                        </p>
                    </div>

                    <!-- Action buttons -->
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex items-center justify-between gap-3">
                        <a href="{{ route('admin.partners.index') }}" class="px-4 py-2 text-xs font-medium text-slate-600 hover:text-slate-800 hover:bg-slate-50 rounded-lg border border-slate-200 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 active:bg-emerald-800 shadow-sm transition inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Perbarui Tempat
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.L === 'undefined') return;

            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');

            let initialLat = parseFloat(latInput.value) || -7.7956;
            let initialLng = parseFloat(lngInput.value) || 110.3695;

            const pickerMap = window.L.map('picker-map').setView([initialLat, initialLng], 14);

            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(pickerMap);

            const pickerMarker = window.L.marker([initialLat, initialLng], {
                draggable: true
            }).addTo(pickerMap);

            function updateInputs(lat, lng) {
                latInput.value = Number(lat).toFixed(7);
                lngInput.value = Number(lng).toFixed(7);
            }

            pickerMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                updateInputs(pos.lat, pos.lng);
            });

            pickerMap.on('click', function (e) {
                pickerMarker.setLatLng(e.latlng);
                updateInputs(e.latlng.lat, e.latlng.lng);
            });

            function syncFromInputs() {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                    pickerMarker.setLatLng([lat, lng]);
                    pickerMap.setView([lat, lng]);
                }
            }

            latInput.addEventListener('change', syncFromInputs);
            lngInput.addEventListener('change', syncFromInputs);

            setTimeout(function () {
                pickerMap.invalidateSize();
            }, 200);
        });
    </script>
    @endpush
</x-layouts.admin>
