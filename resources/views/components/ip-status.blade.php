<div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
    @props(['status'])

    @php
        $styles = [
            'normal'      => 'bg-green-100 text-green-800',
            'watched'     => 'bg-yellow-100 text-yellow-800',
            'blocked'     => 'bg-red-100 text-red-800',
            'whitelisted' => 'bg-blue-100 text-blue-800',
    ];
        $labels = [
            'normal'      => 'Normale',
            'watched'     => 'Surveillée',
            'blocked'     => 'Bloquée',
            'whitelisted' => 'Liste blanche',
    ];
    @endphp

<span class="px-2 py-1 rounded text-xs font-semibold {{ $styles[$status] ?? 'bg-gray-100 text-gray-800' }}">
    {{ $labels[$status] ?? $status }}
</span>
</div>