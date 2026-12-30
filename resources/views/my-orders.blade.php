@extends('layouts.public')

@section('title', 'Pesanan Saya')

@section('content')

@if (session('status'))
    <div class="mb-6 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-center text-sm font-medium text-green-700">
        {{ session('status') }}
    </div>
@endif

<div class="text-center">
    <h1 class="text-4xl font-bold">Pesanan Saya</h1>
    <p class="mt-3 text-neutral-500">Pantau status laundry kamu di sini.</p>
</div>

@php
    $langkah = [
        'menunggu' => 'Menunggu',
        'diterima' => 'Diterima',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai'
    ];

    $urutan = array_keys($langkah);
@endphp

<div class="mx-auto mt-10 max-w-3xl space-y-5">
    @forelse ($orders as $order)
        @php
            $posisi = array_search($order->status, $urutan);
        @endphp

        <div class="card">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <p class="text-lg font-semibold">
                        {{ $order->kategori }} - {{ $order->layanan }}
                    </p>

                    <p class="text-sm text-neutral-500">
                        {{ $order->jumlah }}
                        {{ $order->kategori === 'Cuci Sepatu' ? 'pasang' : 'kg' }}
                        &middot; Dipesan {{ $order->created_at->format('d M Y H:i') }}
                    </p>
                </div>

                <span class="text-sm text-neutral-400">
                    #{{ $order->id }}
                </span>
            </div>

            {{-- Tahapan status --}}
            <div class="mt-4 grid grid-cols-4 gap-2 text-center text-xs font-semibold">
                @foreach ($langkah as $kunci => $label)
                    <div class="rounded-lg px-2 py-2
                        {{ $loop->index <= $posisi ? 'bg-blue-600 text-white' : 'bg-neutral-100 text-neutral-400' }}">
                        {{ $label }}
                    </div>
                @endforeach
            </div>

            {{-- Foto progres dari admin --}}
            @if ($order->photos->isNotEmpty())
                <div class="mt-5">
                    <p class="mb-3 text-sm font-semibold">
                        Foto Progres Pengerjaan
                    </p>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($order->photos as $photo)
                            <div>
                                <a href="{{ asset('storage/'.$photo->path) }}" target="_blank">
                                    <img
                                        src="{{ asset('storage/'.$photo->path) }}"
                                        alt="{{ $photo->keterangan ?? 'Foto progres pesanan' }}"
                                        class="aspect-square w-full rounded-xl border object-cover shadow-sm transition hover:opacity-80"
                                    >
                                </a>

                                @if ($photo->keterangan)
                                    <p class="mt-2 text-xs text-neutral-500">
                                        {{ $photo->keterangan }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Keterangan status --}}
            <p class="mt-4 text-sm text-neutral-600">
                @switch($order->status)
                    @case('menunggu')
                        Pesananmu sudah masuk dan menunggu konfirmasi admin.
                        @break

                    @case('diterima')
                        Pesananmu sudah diterima. Kami segera memprosesnya.
                        @break

                    @case('diproses')
                        Laundry kamu sedang dikerjakan.
                        @break

                    @case('selesai')
                        Laundry kamu sudah selesai. Terima kasih!
                        @break
                @endswitch
            </p>

            <p class="mt-2 text-sm text-neutral-500">
                Alamat: {{ $order->alamat }}
            </p>

            @if ($order->status === 'menunggu')
                <a href="{{ route('order.edit', $order) }}"
                   class="mt-3 inline-block rounded-lg bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                    Edit Pesanan
                </a>
            @endif
        </div>

    @empty
        <div class="card text-center text-neutral-500">
            Kamu belum punya pesanan.
            <a href="{{ route('order.create') }}" class="font-semibold text-blue-600 hover:underline">
                Pesan sekarang
            </a>
        </div>
    @endforelse
</div>

@endsection