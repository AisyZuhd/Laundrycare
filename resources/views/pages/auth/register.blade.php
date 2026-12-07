@extends('layouts.public')

@section('title', 'Daftar')

@section('content')

<div class="text-center">
    <h1 class="text-4xl font-bold">Buat Akun Laundrycare</h1>
    <p class="mt-3 text-neutral-500">Daftar untuk mulai memesan layanan laundry dan cuci sepatu.</p>
</div>

<form method="POST" action="{{ route('register.store') }}" class="card mx-auto mt-10 max-w-md space-y-5">
    @csrf

    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Nama Lengkap</label>
        <input id="name" type="text" name="name" required autofocus autocomplete="name"
               value="{{ old('name') }}" placeholder="Nama lengkap"
               class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input id="email" type="email" name="email" required autocomplete="email"
               value="{{ old('email') }}" placeholder="nama@email.com"
               class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="mb-1 block text-sm font-medium">Password</label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
               placeholder="Password"
               class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="mb-1 block text-sm font-medium">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required
               autocomplete="new-password" placeholder="Ulangi password"
               class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>

    <button type="submit"
            class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
        Daftar
    </button>

    <p class="text-center text-sm text-neutral-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Login</a>
    </p>
</form>

@endsection