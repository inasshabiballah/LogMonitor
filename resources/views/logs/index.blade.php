<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold mb-6 text-soc-text">Historique des connexions</h1>

        <form method="GET" action="{{ route('admin.logs') }}"
              class="mb-6 flex flex-wrap gap-3 items-end">

            <div>
                <label class="label">Utilisateur</label>
                <input type="text" name="username"
                       placeholder="Rechercher un e-mail"
                       value="{{ request('username') }}"
                       class="input w-auto">
            </div>

            <div>
                <label class="label">Statut</label>
                <select name="status" class="input w-auto pr-10">
                    <option value="">Tous les statuts</option>
                    <option value="success" @selected(request('status') === 'success')>Succès</option>
                    <option value="failed" @selected(request('status') === 'failed')>Échec</option>
                </select>
            </div>

            <div>
                <label class="label">Date</label>
                <input type="date" name="date"
                       value="{{ request('date') }}"
                       class="input w-auto">
            </div>

            <button type="submit" class="btn-primary">Filtrer</button>
            <a href="{{ route('admin.logs') }}" class="btn-ghost">Réinitialiser</a>
        </form>

        <div class="card overflow-x-auto bg-gradient-to-br from-soc-card to-soc-bg">
            <table class="table-soc">
                <thead>
                    <tr>
                        <th>Utilisateur</th>
                        <th>IP</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->username_tried }}</td>
                            <td>{{ $log->ip_address }}</td>
                            <td>
                                @if($log->status === 'success')
                                    <span class="badge badge-success">Succès</span>
                                @else
                                    <span class="badge badge-danger">Échec</span>
                                @endif
                            </td>
                            <td>{{ $log->logged_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-soc-muted">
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