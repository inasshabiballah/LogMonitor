<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Tableau de bord administrateur</h1>
        <p>Bienvenue, {{ auth()->user()->name }}.</p>

        <div class="mt-4 space-x-4">
            <a class="underline text-blue-600" href="{{ route('admin.logs') }}">
                Historique des connexions
            </a>
        </div>
    </div>
</x-app-layout>