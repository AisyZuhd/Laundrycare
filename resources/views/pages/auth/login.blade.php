@extends('layouts.public')

@section('title', 'Login')

@section('content')

<div class="text-center">
    <h1 class="text-4xl font-bold">Masuk ke Laundrycare</h1>
    <p class="mt-3 text-neutral-500">Masukkan email dan password untuk melanjutkan.</p>
</div>

<form method="POST" action="{{ route('login.store') }}" class="card mx-auto mt-10 max-w-md space-y-5">
    @csrf

    @if (session('status'))
        <div class="rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-center text-sm font-medium text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input id="email" type="email" name="email" required autofocus autocomplete="email"
               value="{{ old('email') }}" placeholder="nama@email.com"
               class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <div class="mb-1 flex items-center justify-between">
            <label for="password" class="block text-sm font-medium">Password</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Lupa password?</a>
            @endif
        </div>
        <input id="password" type="password" name="password" required autocomplete="current-password"
               placeholder="Password"
               class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="remember" class="rounded border-neutral-300" @checked(old('remember'))>
        Ingat saya
    </label>

    <button type="submit"
            class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
        Login
    </button>

    <p class="text-center text-sm text-neutral-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar</a>
    </p>
</form>

@endsection