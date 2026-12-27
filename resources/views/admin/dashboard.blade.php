<x-app-layout>
    <div class="p-4 sm:p-6 max-w-7xl mx-auto space-y-6">

        {{-- Cartes de statistiques (données réelles) --}}
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <x-stat-card label="Total Login Attempts" :value="$totalLogs" icon="key" color="primary" />
            <x-stat-card label="Successful Logins" :value="$successful" icon="check" color="success" />
            <x-stat-card label="Failed Logins" :value="$failed" icon="x-circle" color="danger" />
            <x-stat-card label="Blocked IPs" :value="$blockedIps" icon="ban" color="danger" />
            <x-stat-card label="Watched IPs" :value="$watchedIps" icon="eye" color="warning" />
            <x-stat-card label="Monitored IPs" :value="$totalIps" icon="globe" color="primary" />
        </div>

        {{-- Ligne 1 : activité + distribution du risque --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <div class="card p-5 xl:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold">Login Activity</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.dashboard', ['days' => 7]) }}"
                           class="btn-sm {{ $days === 7 ? 'btn-primary' : 'btn-ghost' }}">7 days</a>
                        <a href="{{ route('admin.dashboard', ['days' => 30]) }}"
                           class="btn-sm {{ $days === 30 ? 'btn-primary' : 'btn-ghost' }}">30 days</a>
                    </div>
                </div>
                <div class="relative h-72">
                    <canvas id="chart-activity"></canvas>
                    <p data-empty="chart-activity" class="hidden absolute inset-0 flex items-center justify-center text-sm text-soc-muted">
                        No login data for this period.
                    </p>
                </div>
            </div>

            <div class="card p-5">
                <h2 class="font-semibold mb-4">Risk Distribution</h2>
                <div class="relative h-72">
                    <canvas id="chart-risk"></canvas>
                    <p data-empty="chart-risk" class="hidden absolute inset-0 flex items-center justify-center text-sm text-soc-muted">
                        No monitored IP yet.
                    </p>
                </div>
            </div>
        </div>

        {{-- Ligne 2 : top IP + règles --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

            <div class="card p-5">
                <h2 class="font-semibold mb-4">Top Risky IPs</h2>
                <div class="relative h-72">
                    <canvas id="chart-top"></canvas>
                    <p data-empty="chart-top" class="hidden absolute inset-0 flex items-center justify-center text-sm text-soc-muted">
                        No IP with a score yet.
                    </p>
                </div>
            </div>

            <div class="card p-5">
                <h2 class="font-semibold mb-4">Detection Rules</h2>
                <div class="relative h-72">
                    <canvas id="chart-rules"></canvas>
                    <p data-empty="chart-rules" class="hidden absolute inset-0 flex items-center justify-center text-sm text-soc-muted">
                        No rule triggered yet.
                    </p>
                </div>
            </div>
        </div>

        {{-- Ligne 3 : tableaux --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

            <div class="card overflow-hidden">
                <div class="px-5 py-4 flex items-center justify-between">
                    <h2 class="font-semibold">Top 5 risky IPs</h2>
                    <a href="{{ route('admin.ips') }}" class="text-xs text-soc-primary hover:underline">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-soc">
                        <thead><tr><th>IP</th><th>Score</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($topIps as $ip)
                                <tr>
                                    <td class="font-mono">
                                        <a class="text-soc-primary hover:underline" href="{{ route('admin.ips.show', $ip) }}">{{ $ip->ip_address }}</a>
                                    </td>
                                    <td>{{ $ip->score }}</td>
                                    <td><x-ip-status :status="$ip->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-soc-muted py-6">No IP yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="px-5 py-4 flex items-center justify-between">
                    <h2 class="font-semibold">Latest login attempts</h2>
                    <a href="{{ route('admin.logs') }}" class="text-xs text-soc-primary hover:underline">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-soc">
                        <thead><tr><th>Account</th><th>IP</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($latestLogs as $log)
                                <tr>
                                    <td>{{ $log->username_tried }}</td>
                                    <td class="font-mono">{{ $log->ip_address }}</td>
                                    <td>
                                        @if($log->status === 'success')
                                            <span class="badge badge-success">Success</span>
                                        @else
                                            <span class="badge badge-danger">Failed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-soc-muted py-6">No login yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Données des graphiques (JSON lu par resources/js/charts.js) --}}
    <script type="application/json" id="chart-data">@json($charts)</script>
</x-app-layout>