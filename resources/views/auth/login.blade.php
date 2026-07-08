@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h1 class="text-xl font-semibold mb-6 text-gray-800">Masuk ke Akun</h1>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-600">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded bg-red-50 p-3 text-sm text-red-600">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-gray-500 focus:ring-gray-500">
        </div>

        <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" class="rounded border-gray-300">
            <label for="remember" class="ml-2 text-sm text-gray-600">Ingat saya</label>
        </div>

        <button type="submit"
                class="w-full rounded bg-gray-800 px-4 py-2 text-white hover:bg-gray-700 transition">
            Masuk
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-gray-800 underline">Daftar di sini</a>
    </p>
@endsection