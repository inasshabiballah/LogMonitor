<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Historique des connexions</h1>

        <form method="GET" action="{{ route('admin.logs') }}"
              class="mb-6 flex flex-wrap gap-3 items-end">

            <div>
                <label class="block text-sm text-gray-600">Utilisateur</label>
                <input type="text" name="username"
                       placeholder="Rechercher un e-mail"
                       value="{{ request('username') }}"
                       class="border-gray-300 rounded-md text-sm">
            </div>

            <div>
                <label class="block text-sm text-gray-600">Statut</label>
                <select name="status" class="border-gray-300 rounded-md text-sm">
                    <option value="">Tous les statuts</option>
                    <option value="success" @selected(request('status') === 'success')>Succès</option>
                    <option value="failed" @selected(request('status') === 'failed')>Échec</option>
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600">Date</label>
                <input type="date" name="date"
                       value="{{ request('date') }}"
                       class="border-gray-300 rounded-md text-sm">
            </div>

            <button type="submit"
                    class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
                Filtrer
            </button>

            <a href="{{ route('admin.logs') }}"
               class="px-4 py-2 border border-gray-300 rounded-md text-sm">
                Réinitialiser
            </a>
        </form>

        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">Utilisateur</th>
                        <th class="px-4 py-3">IP</th>
                        <th class="px-4 py-3">Statut</th>
                        <th class="px-4 py-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $log->username_tried }}</td>
                            <td class="px-4 py-3">{{ $log->ip_address }}</td>
                            <td class="px-4 py-3">
                                @if($log->status === 'success')
                                    <span class="px-2 py-1 rounded bg-green-100 text-green-800">Succès</span>
                                @else
                                    <span class="px-2 py-1 rounded bg-red-100 text-red-800">Échec</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $log->logged_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                Aucune connexion trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>