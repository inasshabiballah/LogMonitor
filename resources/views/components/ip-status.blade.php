@props(['status'])

@php
    $map = [
        'normal'      => ['badge-success', 'Normal'],
        'watched'     => ['badge-warning', 'Watched'],
        'blocked'     => ['badge-danger', 'Blocked'],
        'whitelisted' => ['badge-info', 'Whitelisted'],
    ];
    [$class, $label] = $map[$status] ?? ['badge-info', $status];
@endphp

<span class="badge {{ $class }}">
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $label }}
</span>