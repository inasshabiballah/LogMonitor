<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Historique des événements de score</h1>

        <form method="GET" action="{{ route('admin.events') }}" class="mb-6 flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-sm text-gray-600">Adresse IP</label>
                <input type="text" name="ip" value="{{ request('ip') }}"
                       class="border-gray-300 rounded-md text-sm" placeholder="192.0.2.">
            </div>
            <div>
                <label class="block text-sm text-gray-600">Règle</label>
                <select name="rule" class="border-gray-300 rounded-md text-sm">
                    <option value="">Toutes</option>
                    @foreach($rules as $rule)
                        <option value="{{ $rule }}" @selected(request('rule') === $rule)>{{ $rule }}</option>
                    @endforeach
                </select>
            </div>
            <button class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Filtrer</button>
            <a href="{{ route('admin.events') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm">Réinitialiser</a>
        </form>

        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">IP</th>
                        <th class="px-4 py-3">Règle</th>
                        <th class="px-4 py-3">Points</th>
                        <th class="px-4 py-3">Raison</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $event->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="px-4 py-3 font-mono">{{ $event->ip_address }}</td>
                            <td class="px-4 py-3 font-mono">{{ $event->rule_name }}</td>
                            <td class="px-4 py-3 {{ $event->points < 0 ? 'text-green-700' : '' }}">
                                {{ $event->points > 0 ? '+' : '' }}{{ $event->points }}
                            </td>
                            <td class="px-4 py-3">{{ $event->reason }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucun événement.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</x-app-layout>