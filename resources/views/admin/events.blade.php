<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Historique des événements de score</h1>

        <form method="GET" action="{{ route('admin.events') }}" class="mb-6 flex flex-wrap gap-3 items-end">
            <div>
                <label class="label">Adresse IP</label>
                <input type="text" name="ip" value="{{ request('ip') }}"
                       class="input w-auto" placeholder="192.0.2.">
            </div>
            <div>
                <label class="label">Règle</label>
                <select name="rule" class="input w-auto pr-10">
                    <option value="">Toutes</option>
                    @foreach($rules as $rule)
                        <option value="{{ $rule }}" @selected(request('rule') === $rule)>{{ $rule }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn-primary">Filtrer</button>
            <a href="{{ route('admin.events') }}" class="btn-ghost">Réinitialiser</a>
        </form>

        <div class="card overflow-x-auto bg-gradient-to-br from-soc-card to-soc-bg">
            <table class="table-soc">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>IP</th>
                        <th>Règle</th>
                        <th>Points</th>
                        <th>Raison</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $event->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="font-mono">{{ $event->ip_address }}</td>
                            <td class="font-mono">{{ $event->rule_name }}</td>
                            <td class="{{ $event->points < 0 ? 'text-emerald-300' : '' }}">
                                {{ $event->points > 0 ? '+' : '' }}{{ $event->points }}
                            </td>
                            <td>{{ $event->reason }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-soc-muted">Aucun événement.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</x-app-layout>