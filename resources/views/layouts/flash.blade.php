@if (session('success'))
    <div class="mb-4 rounded border border-circuit/30 bg-circuit/10 p-3 text-sm text-circuit tv-mono">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded border border-alert/30 bg-alert/10 p-3 text-sm text-alert tv-mono">
        {{ session('error') }}
    </div>
@endif