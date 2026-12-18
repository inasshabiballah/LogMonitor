<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Gestion des adresses IP</h1>

        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">Adresse IP</th>
                        <th class="px-4 py-3">Score</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Dernier événement</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ips as $ip)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-mono">{{ $ip->ip_address }}</td>
                            <td class="px-4 py-3">{{ $ip->score }}</td>
                            <td class="px-4 py-3">
                                <x-ip-status :status="$ip->status" />
                            </td>
                            <td class="px-4 py-3">
                                {{ $ip->last_event_at?->format('d/m/Y H:i') ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2 items-center">
                                    <a href="{{ route('admin.ips.show', $ip) }}"
                                       class="text-blue-600 underline">Détails</a>

                                    @if(!in_array($ip->status, ['blocked', 'whitelisted']))
                                        <form method="POST" action="{{ route('admin.ips.block', $ip) }}">
                                            @csrf
                                            <button class="px-2 py-1 bg-red-600 text-white rounded text-xs">Bloquer</button>
                                        </form>
                                    @endif

                                    @if($ip->status === 'blocked')
                                        <form method="POST" action="{{ route('admin.ips.unblock', $ip) }}">
                                            @csrf
                                            <button class="px-2 py-1 bg-green-600 text-white rounded text-xs">Débloquer</button>
                                        </form>
                                    @endif

                                    @if($ip->status !== 'whitelisted')
                                        <form method="POST" action="{{ route('admin.ips.whitelist', $ip) }}">
                                            @csrf
                                            <button class="px-2 py-1 bg-gray-700 text-white rounded text-xs">Liste blanche</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.ips.unwhitelist', $ip) }}">
                                            @csrf
                                            <button class="px-2 py-1 border border-gray-400 rounded text-xs">Retirer</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Aucune adresse IP enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $ips->links() }}</div>
    </div>
</x-app-layout>