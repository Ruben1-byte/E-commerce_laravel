@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <h1 class="text-xl font-semibold mb-6 text-gray-800">Buat Akun Baru</h1>

    @if ($errors->any())
        <div class="mb-4 rounded bg-red-50 p-3 text-sm text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        </div>

        <button type="submit"
                class="w-full rounded bg-gray-800 px-4 py-2 text-white hover:bg-gray-700 transition">
            Daftar
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-gray-800 underline">Masuk di sini</a>
    </p>
@endsection