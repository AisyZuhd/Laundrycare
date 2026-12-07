<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrderPhotoController extends Controller
{
    /**
     * Halaman upload dan daftar foto progres satu pesanan.
     */
    public function index(Order $order): View
    {
        $order->load('user', 'photos');

        return view('admin-order-photos', ['order' => $order]);
    }

    /**
     * Simpan foto progres baru.
     */
    public function store(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ]);

        $order->photos()->create([
            'path' => $request->file('foto')->store('order-photos', 'public'),
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return back()->with('status', 'Foto progres berhasil diunggah.');
    }

    /**
     * Hapus foto beserta filenya.
     */
    public function destroy(OrderPhoto $photo): RedirectResponse
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('status', 'Foto dihapus.');
    }
}