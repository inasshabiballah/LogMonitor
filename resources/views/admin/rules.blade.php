<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">

        <h1 class="text-2xl font-bold mb-2">Configuration des règles</h1>
        <p class="text-sm text-soc-muted mb-6">
            Lecture seule. Les valeurs se modifient dans <code>config/logmonitor.php</code>.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="card bg-gradient-to-br from-soc-card to-soc-bg p-4">
                <h2 class="font-semibold mb-3">Points par règle</h2>
                <table class="w-full text-sm">
                    @foreach($rules as $name => $points)
                        <tr class="border-t border-soc-border">
                            <td class="py-2 font-mono">{{ $name }}</td>
                            <td class="py-2 text-right">+{{ $points }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <div class="card bg-gradient-to-br from-soc-card to-soc-bg p-4">
                <h2 class="font-semibold mb-3">Seuils</h2>
                <table class="w-full text-sm">
                    <tr class="border-t border-soc-border"><td class="py-2">Surveillée à partir de</td><td class="py-2 text-right">{{ $thresholds['watched'] }}</td></tr>
                    <tr class="border-t border-soc-border"><td class="py-2">Bloquée au-dessus de</td><td class="py-2 text-right">{{ $thresholds['blocked'] }}</td></tr>
                    <tr class="border-t border-soc-border"><td class="py-2">Décroissance par heure</td><td class="py-2 text-right">−{{ $decay['points_per_hour'] }}</td></tr>
                </table>

                <h2 class="font-semibold mt-6 mb-3">Fenêtres d'analyse</h2>
                <table class="w-full text-sm">
                    @foreach($windows as $name => $value)
                        <tr class="border-t border-soc-border">
                            <td class="py-2 font-mono">{{ $name }}</td>
                            <td class="py-2 text-right">{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</x-app-layout>