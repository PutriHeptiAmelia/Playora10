<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Booking;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // User upload bukti bayar
    public function bayar(Request $request, Booking $booking)
    {
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('bukti_bayar')->store('bukti', 'public');

        $booking->pembayaran->update([
            'bukti_bayar' => $path,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload.');
    }

    // Admin verifikasi pembayaran
    public function verifikasi(Pembayaran $pembayaran)
    {
        $pembayaran->update([
            'status'       => 'paid',
            'confirmed_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran diverifikasi.');
    }

    // Admin tolak pembayaran
    public function tolak(Pembayaran $pembayaran)
    {
        $pembayaran->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}