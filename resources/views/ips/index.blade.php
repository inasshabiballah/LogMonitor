<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Gestion des adresses IP</h1>

        @if(session('success'))
            <div class="flash-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card overflow-x-auto bg-gradient-to-br from-soc-card to-soc-bg">
            <table class="table-soc">
                <thead>
                    <tr>
                        <th>Adresse IP</th>
                        <th>Score</th>
                        <th>Statut</th>
                        <th>Dernier événement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ips as $ip)
                        <tr>
                            <td class="font-mono">{{ $ip->ip_address }}</td>
                            <td>{{ $ip->score }}</td>
                            <td>
                                <x-ip-status :status="$ip->status" />
                            </td>
                            <td>
                                {{ $ip->last_event_at?->format('d/m/Y H:i') ?? '—' }}
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-2 items-center">
                                    <a href="{{ route('admin.ips.show', $ip) }}"
                                       class="text-soc-primary hover:underline">Détails</a>

                                    @if(!in_array($ip->status, ['blocked', 'whitelisted']))
                                        <form method="POST" action="{{ route('admin.ips.block', $ip) }}">
                                            @csrf
                                            <button class="btn-danger btn-sm">Bloquer</button>
                                        </form>
                                    @endif

                                    @if($ip->status === 'blocked')
                                        <form method="POST" action="{{ route('admin.ips.unblock', $ip) }}">
                                            @csrf
                                            <button class="btn-success btn-sm">Débloquer</button>
                                        </form>
                                    @endif

                                    @if($ip->status !== 'whitelisted')
                                        <form method="POST" action="{{ route('admin.ips.whitelist', $ip) }}">
                                            @csrf
                                            <button class="btn-ghost btn-sm">Liste blanche</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.ips.unwhitelist', $ip) }}">
                                            @csrf
                                            <button class="btn-ghost btn-sm">Retirer</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-soc-muted">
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