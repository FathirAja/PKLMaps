@props(['title' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden']) }}>
    @if(isset($header) || $title)
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            @if(isset($header))
                {{ $header }}
            @else
                <h3 class="font-semibold text-slate-800">{{ $title }}</h3>
            @endif
        </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 text-sm">
            {{ $footer }}
        </div>
    @endif
</div>
