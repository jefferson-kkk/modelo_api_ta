@props(['label', 'value'])

@php $width = min(100, ((int) $value / 180) * 100); @endphp

<div>
    <div class="mb-1 flex items-center justify-between text-xs font-bold uppercase tracking-[.16em] text-slate-300">
        <span>{{ $label }}</span>
        <span class="text-white">{{ $value }}</span>
    </div>
    <div class="h-2 overflow-hidden rounded-full bg-slate-800">
        <div class="h-full rounded-full bg-gradient-to-r from-sky-300 via-cyan-300 to-white shadow-[0_0_18px_rgba(34,211,238,.65)]" style="width: {{ $width }}%"></div>
    </div>
</div>
