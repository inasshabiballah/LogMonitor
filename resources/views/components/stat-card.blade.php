@props(['label', 'value', 'icon', 'color' => 'primary'])

@php
    $colors = [
        'primary' => 'text-soc-primary bg-soc-primary/10',
        'success' => 'text-soc-success bg-soc-success/10',
        'warning' => 'text-soc-warning bg-soc-warning/10',
        'danger'  => 'text-soc-danger bg-soc-danger/10',
    ];
@endphp

<div class="card p-5 flex items-center justify-between transition-transform duration-200 hover:-translate-y-0.5">
    <div>
        <p class="text-xs uppercase tracking-wider text-soc-muted">{{ $label }}</p>
        <p class="mt-2 text-3xl font-bold">{{ number_format($value) }}</p>
    </div>
    <div class="w-11 h-11 rounded-lg flex items-center justify-center {{ $colors[$color] ?? $colors['primary'] }}">
        <x-icon :name="$icon" class="w-6 h-6" />
    </div>
</div>