<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\JenisOlahraga;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    // Halaman daftar lapangan untuk user
    public function index()
    {
        $lapangan = Lapangan::with('jenisOlahraga')
                            ->where('status', 'active')
                            ->get();
        return view('user.lapangan', compact('lapangan'));
    }

    // Halaman kelola lapangan untuk admin
    public function adminIndex()
    {
        $lapangan      = Lapangan::with('jenisOlahraga')->get();
        $jenisOlahraga = JenisOlahraga::all();
        return view('admin.lapangan', compact('lapangan', 'jenisOlahraga'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_olahraga_id' => 'required|exists:jenis_olahraga,id',
            'nama'              => 'required|string|max:100',
            'harga_per_jam'     => 'required|numeric|min:0',
            'status'            => 'required|in:active,inactive',
            'fasilitas'         => 'nullable|string',
        ]);

        Lapangan::create($request->all());
        return back()->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'harga_per_jam' => 'required|numeric|min:0',
            'status'        => 'required|in:active,inactive',
            'fasilitas'     => 'nullable|string',
        ]);

        $lapangan->update($request->all());
        return back()->with('success', 'Lapangan berhasil diupdate.');
    }

    public function destroy(Lapangan $lapangan)
    {
        $lapangan->delete();
        return back()->with('success', 'Lapangan berhasil dihapus.');
    }
}