@if (session('success'))
    <div class="mb-4 rounded bg-green-50 border border-green-200 p-3 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded bg-red-50 border border-red-200 p-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
@endif