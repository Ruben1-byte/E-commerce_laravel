@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <div class="max-w-3xl bg-white rounded-lg border p-6">
        @include('partials.errors')

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @include('admin.products._form', ['product' => null])

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded bg-gray-800 text-white px-5 py-2 hover:bg-gray-700">Simpan Produk</button>
                <a href="{{ route('admin.products.index') }}" class="rounded border px-5 py-2 hover:border-gray-500">Batal</a>
            </div>
        </form>
    </div>
@endsection