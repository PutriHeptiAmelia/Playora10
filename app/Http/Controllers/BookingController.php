<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Dashboard user — lihat booking miliknya
    public function index()
    {
        $bookings = Booking::with(['lapangan', 'pembayaran'])
                           ->where('user_id', auth()->id())
                           ->latest()
                           ->get();
        return view('user.dashboard', compact('bookings'));
    }

    // Form booking lapangan
    public function create(Lapangan $lapangan)
    {
        return view('user.booking', compact('lapangan'));
    }

    // Simpan booking baru
    public function store(Request $request)
    {
        $request->validate([
            'lapangan_id' => 'required|exists:lapangan,id',
            'tanggal'     => 'required|date|after_or_equal:today',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'durasi_jam'  => 'required|integer|min:1',
        ]);

        $lapangan = Lapangan::findOrFail($request->lapangan_id);

        // Cek konflik jadwal
        $konflik = Booking::where('lapangan_id', $request->lapangan_id)
            ->where('tanggal', $request->tanggal)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($request) {
                $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                      ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai]);
            })->exists();

        if ($konflik) {
            return back()->withErrors(['jam_mulai' => 'Jadwal sudah dibooking orang lain.']);
        }

        // Hitung total harga
        $total = $request->durasi_jam * $lapangan->harga_per_jam;

        $booking = Booking::create([
            'user_id'     => auth()->id(),
            'lapangan_id' => $request->lapangan_id,
            'tanggal'     => $request->tanggal,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'durasi_jam'  => $request->durasi_jam,
            'total_harga' => $total,
            'status'      => 'pending',
        ]);

        // Otomatis buat data pembayaran dengan status unpaid
        Pembayaran::create([
            'booking_id' => $booking->id,
            'jumlah'     => $total,
            'status'     => 'unpaid',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Booking berhasil, menunggu konfirmasi admin.');
    }

    // Riwayat booking user
    public function riwayat()
    {
        $bookings = Booking::with(['lapangan', 'pembayaran'])
                           ->where('user_id', auth()->id())
                           ->latest()
                           ->get();
        return view('user.riwayat', compact('bookings'));
    }

    // Admin — lihat semua booking
    public function adminIndex()
    {
        $bookings = Booking::with(['user', 'lapangan', 'pembayaran'])
                           ->latest()
                           ->get();
        return view('admin.dashboard', compact('bookings'));
    }

    // Admin konfirmasi booking
    public function konfirmasi(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return back()->with('success', 'Booking dikonfirmasi.');
    }

    // Admin batalkan booking
    public function batal(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking dibatalkan.');
    }
}