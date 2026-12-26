<x-app-layout>
    <div class="p-4 sm:p-6 max-w-3xl mx-auto">
        <div class="card p-6">
            <p class="text-xs uppercase tracking-wider text-soc-muted">Account</p>
            <h2 class="text-xl font-semibold mt-1">Welcome, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-soc-muted mt-2">You're logged in. The monitoring console is reserved for administrators.</p>
            <a href="{{ route('profile.edit') }}" class="btn-ghost mt-4">Edit my profile</a>
        </div>
    </div>
</x-app-layout>