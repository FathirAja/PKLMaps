<x-layouts.app title="Halaman Tidak Ditemukan (404)">
    <div class="min-h-[calc(100vh-16rem)] flex items-center justify-center px-4 py-16">
        <div class="text-center max-w-md">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 mb-4 border border-emerald-100">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">404</h1>
            <h2 class="text-lg font-semibold text-slate-800 mt-2">Halaman Tidak Ditemukan</h2>
            <p class="text-sm text-slate-500 mt-2 mb-6">
                Maaf, data tempat atau halaman yang Anda tuju tidak ditemukan atau sudah dinonaktifkan.
            </p>
            <div class="flex items-center justify-center gap-3">
                <x-button as="a" :href="route('map')">
                    Buka Peta Tempat
                </x-button>
                <x-button as="a" :href="route('home')" variant="outline">
                    Kembali ke Beranda
                </x-button>
            </div>
        </div>
    </div>
</x-layouts.app>
