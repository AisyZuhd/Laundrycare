@extends('layouts.public')

@section('title', 'Foto Progres Pesanan')

@section('content')

<div class="text-center">
    <h1 class="text-3xl font-bold">Foto Progres Pesanan #{{ $order->id }}</h1>
    <p class="mt-2 text-neutral-500">
        {{ $order->user->name }} &middot; {{ $order->layanan }} &middot; Status: {{ ucfirst($order->status) }}
    </p>
</div>

@if (session('status'))
    <div class="mx-auto mt-6 max-w-lg rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-center text-sm font-medium text-green-700">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('admin.photos.store', $order) }}" enctype="multipart/form-data"
      class="card mx-auto mt-8 max-w-lg space-y-4">
    @csrf

    <div>
        <label for="foto" class="mb-1 block text-sm font-medium">Foto (JPG/PNG, maks. 2 MB)</label>
        <input id="foto" type="file" name="foto" accept="image/*" required
               class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm">
        @error('foto')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="keterangan" class="mb-1 block text-sm font-medium">Keterangan (opsional)</label>
        <input id="keterangan" type="text" name="keterangan" value="{{ old('keterangan') }}"
               placeholder="Contoh: Sedang dikeringkan"
               class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @error('keterangan')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
            class="w-full rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
        Unggah Foto
    </button>
</form>

<div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($order->photos as $photo)
        <figure class="card p-3">
            <img src="{{ asset('storage/'.$photo->path) }}" alt="Foto progres"
                 class="aspect-square w-full rounded-lg object-cover">
            <figcaption class="mt-3 text-sm">
                <p class="font-semibold">{{ $photo->keterangan ?? 'Update proses' }}</p>
                <p class="text-neutral-500">{{ $photo->created_at->format('d M Y H:i') }}</p>
            </figcaption>
            <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}"
                  onsubmit="return confirm('Hapus foto ini?')" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
            </form>
        </figure>
    @empty
        <p class="col-span-full text-center text-neutral-500">Belum ada foto progres.</p>
    @endforelse
</div>

<p class="mt-8 text-center">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Kembali ke Dashboard</a>
</p>

@endsection