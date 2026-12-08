@props([
    'percent' => 0,
    'value' => '0',
    'unit' => '',
    'label' => '',
    'sublabel' => '',
    'color' => '#059669',
    'trackColor' => '#e2f2eb',
    'size' => 'md',
    'ringId' => null,
    'valueId' => null,
    'percentId' => null,
])

@php
    $pct = max(0, min(100, (int) $percent));
    $dimensions = match ($size) {
        'sm' => ['box' => 'w-20 h-20', 'r' => 34, 'stroke' => 7, 'val' => 'text-base', 'pct' => 'text-[10px]'],
        'lg' => ['box' => 'w-44 h-44', 'r' => 74, 'stroke' => 12, 'val' => 'text-3xl', 'pct' => 'text-xs'],
        default => ['box' => 'w-32 h-32', 'r' => 54, 'stroke' => 10, 'val' => 'text-2xl', 'pct' => 'text-xs'],
    };
    $r = $dimensions['r'];
    $cx = $r + $dimensions['stroke'];
    $vb = $cx * 2;
    $circumference = round(2 * M_PI * $r, 2);
    $offset = round($circumference * (1 - ($pct / 100)), 2);
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center text-center']) }}>
    <div class="relative {{ $dimensions['box'] }} flex items-center justify-center">
        <svg class="w-full h-full -rotate-90" viewBox="0 0 {{ $vb }} {{ $vb }}">
            <circle
                cx="{{ $cx }}"
                cy="{{ $cx }}"
                r="{{ $r }}"
                fill="none"
                stroke="{{ $trackColor }}"
                stroke-width="{{ $dimensions['stroke'] }}"
            />
            <circle
                @if($ringId) id="{{ $ringId }}" @endif
                cx="{{ $cx }}"
                cy="{{ $cx }}"
                r="{{ $r }}"
                fill="none"
                stroke="{{ $color }}"
                stroke-width="{{ $dimensions['stroke'] }}"
                stroke-linecap="round"
                stroke-dasharray="{{ $circumference }}"
                stroke-dashoffset="{{ $offset }}"
                data-circumference="{{ $circumference }}"
                class="transition-all duration-500 ease-out"
            />
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center px-2">
            <span @if($valueId) id="{{ $valueId }}" @endif class="{{ $dimensions['val'] }} font-extrabold tracking-tight text-slate-900 leading-none">
                {{ $value }}
            </span>
            @if($unit !== '')
                <span class="mt-0.5 text-[11px] font-medium text-slate-500 leading-none">{{ $unit }}</span>
            @endif
            @if($size !== 'sm')
                <span @if($percentId) id="{{ $percentId }}" @endif class="mt-1 {{ $dimensions['pct'] }} font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">
                    {{ $pct }}%
                </span>
            @endif
        </div>
    </div>

    @if($label !== '')
        <p class="mt-2.5 text-sm font-bold text-slate-800">{{ $label }}</p>
    @endif
    @if($sublabel !== '')
        <p class="mt-0.5 text-xs text-slate-500">{{ $sublabel }}</p>
    @endif
</div>
