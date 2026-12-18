<x-app-layout>
    <div class="p-6 max-w-7xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Tableau de bord administrateur</h1>

        {{-- Cartes de statistiques --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">Connexions</p>
                <p class="text-3xl font-bold">{{ $totalLogs }}</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">Réussies</p>
                <p class="text-3xl font-bold text-green-600">{{ $successful }}</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">Échouées</p>
                <p class="text-3xl font-bold text-red-600">{{ $failed }}</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">IP surveillées</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $watchedIps }}</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <p class="text-xs text-gray-500">IP bloquées</p>
                <p class="text-3xl font-bold text-red-700">{{ $blockedIps }}</p>
            </div>
        </div>

        {{-- Graphique simple en barres --}}
        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <h2 class="font-semibold mb-3">Réussites et échecs</h2>

            <div class="mb-3">
                <div class="flex justify-between text-xs text-gray-600 mb-1">
                    <span>Réussies</span><span>{{ $successPct }} %</span>
                </div>
                <div class="w-full bg-gray-200 rounded h-4">
                    <div class="bg-green-500 h-4 rounded" style="width: {{ $successPct }}%"></div>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-xs text-gray-600 mb-1">
                    <span>Échouées</span><span>{{ $failedPct }} %</span>
                </div>
                <div class="w-full bg-gray-200 rounded h-4">
                    <div class="bg-red-500 h-4 rounded" style="width: {{ $failedPct }}%"></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            {{-- Top 5 IP --}}
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="font-semibold mb-3">Top 5 des IP à risque</h2>
                <table class="w-full text-sm">
                    @forelse($topIps as $ip)
                        <tr class="border-t">
                            <td class="py-2 font-mono">
                                <a class="text-blue-600 underline" href="{{ route('admin.ips.show', $ip) }}">
                                    {{ $ip->ip_address }}
                                </a>
                            </td>
                            <td class="py-2">{{ $ip->score }}</td>
                            <td class="py-2"><x-ip-status :status="$ip->status" /></td>
                        </tr>
                    @empty
                        <tr><td class="py-2 text-gray-500">Aucune IP pour le moment.</td></tr>
                    @endforelse
                </table>
            </div>

            {{-- Dernières connexions --}}
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="font-semibold mb-3">Dernières connexions</h2>
                <table class="w-full text-sm">
                    @forelse($latestLogs as $log)
                        <tr class="border-t">
                            <td class="py-2">{{ $log->username_tried }}</td>
                            <td class="py-2 font-mono">{{ $log->ip_address }}</td>
                            <td class="py-2">
                                @if($log->status === 'success')
                                    <span class="px-2 py-1 rounded bg-green-100 text-green-800 text-xs">Succès</span>
                                @else
                                    <span class="px-2 py-1 rounded bg-red-100 text-red-800 text-xs">Échec</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-2 text-gray-500">Aucune connexion.</td></tr>
                    @endforelse
                </table>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.logs') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Historique des connexions</a>
            <a href="{{ route('admin.ips') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Gestion des IP</a>
        </div>
    </div>
</x-app-layout>