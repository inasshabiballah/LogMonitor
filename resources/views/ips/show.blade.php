<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto">

        <a href="{{ route('admin.ips') }}" class="text-blue-600 underline text-sm">
            ← Retour à la liste
        </a>

        <h1 class="text-2xl font-bold mt-3 mb-4 font-mono">{{ $ip->ip_address }}</h1>

        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">Score</p>
                <p class="text-2xl font-bold">{{ $ip->score }}</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">Statut</p>
                <div class="mt-1"><x-ip-status :status="$ip->status" /></div>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">Bloquée le</p>
                <p class="font-semibold">{{ $ip->blocked_at?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">Dernier événement</p>
                <p class="font-semibold">{{ $ip->last_event_at?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
        </div>

        <h2 class="text-lg font-semibold mb-3">Historique des événements de score</h2>

        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Règle</th>
                        <th class="px-4 py-3">Points</th>
                        <th class="px-4 py-3">Raison</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $event->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="px-4 py-3 font-mono">{{ $event->rule_name }}</td>
                            <td class="px-4 py-3 {{ $event->points < 0 ? 'text-green-700' : '' }}">
                                {{ $event->points > 0 ? '+' : '' }}{{ $event->points }}
                            </td>
                            <td class="px-4 py-3">{{ $event->reason }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                Aucun événement.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</x-app-layout>