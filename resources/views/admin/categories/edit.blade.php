@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="max-w-lg bg-white rounded-lg border p-6">
        @include('partials.errors')

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full rounded border-gray-300 px-3 py-2 border">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="rounded bg-gray-800 text-white px-5 py-2 hover:bg-gray-700">Perbarui</button>
                <a href="{{ route('admin.categories.index') }}" class="rounded border px-5 py-2 hover:border-gray-500">Batal</a>
            </div>
        </form>
    </div>
@endsection