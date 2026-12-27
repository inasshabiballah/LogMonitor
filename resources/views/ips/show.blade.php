<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto">

        <a href="{{ route('admin.ips') }}" class="text-soc-primary hover:underline text-sm">
            ← Retour à la liste
        </a>

        <h1 class="text-2xl font-bold mt-3 mb-4 font-mono">{{ $ip->ip_address }}</h1>

        @if(session('success'))
            <div class="flash-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="card bg-gradient-to-br from-soc-card to-soc-bg p-4">
                <p class="text-xs text-soc-muted">Score</p>
                <p class="text-2xl font-bold">{{ $ip->score }}</p>
            </div>
            <div class="card bg-gradient-to-br from-soc-card to-soc-bg p-4">
                <p class="text-xs text-soc-muted">Statut</p>
                <div class="mt-1"><x-ip-status :status="$ip->status" /></div>
            </div>
            <div class="card bg-gradient-to-br from-soc-card to-soc-bg p-4">
                <p class="text-xs text-soc-muted">Bloquée le</p>
                <p class="font-semibold">{{ $ip->blocked_at?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
            <div class="card bg-gradient-to-br from-soc-card to-soc-bg p-4">
                <p class="text-xs text-soc-muted">Dernier événement</p>
                <p class="font-semibold">{{ $ip->last_event_at?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
        </div>

        <h2 class="text-lg font-semibold mb-3">Historique des événements de score</h2>

        <div class="card overflow-x-auto bg-gradient-to-br from-soc-card to-soc-bg">
            <table class="table-soc">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Règle</th>
                        <th>Points</th>
                        <th>Raison</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $event->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="font-mono">{{ $event->rule_name }}</td>
                            <td class="{{ $event->points < 0 ? 'text-emerald-300' : '' }}">
                                {{ $event->points > 0 ? '+' : '' }}{{ $event->points }}
                            </td>
                            <td>{{ $event->reason }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-soc-muted">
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