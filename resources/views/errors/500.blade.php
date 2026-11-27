<x-layouts.app title="Terjadi Kesalahan (500)">
    <div class="min-h-[calc(100vh-16rem)] flex items-center justify-center px-4 py-16">
        <div class="text-center max-w-md">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-red-50 text-red-600 mb-4 border border-red-100">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">500</h1>
            <h2 class="text-lg font-semibold text-slate-800 mt-2">Terjadi Kesalahan Server</h2>
            <p class="text-sm text-slate-500 mt-2 mb-6">
                Terjadi kendala saat memproses permintaan Anda. Silakan coba beberapa saat lagi.
            </p>
            <div class="flex items-center justify-center gap-3">
                <x-button as="a" :href="route('home')">
                    Kembali ke Beranda
                </x-button>
            </div>
        </div>
    </div>
</x-layouts.app>
