<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPeriksa;
use App\Models\User; // Dokter
use App\Models\Poli;

class JadwalPeriksaController extends Controller
{
    public function create()
    {
        $dokters = User::where('role', 'dokter')->get(); // Ambil semua dokter
        $polis = Poli::all(); // Ambil semua poli
        return view('dokter.jadwal_periksa.create', compact('dokters', 'polis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_dokter' => 'required|exists:users,id',
            'id_poli' => 'required|exists:polis,id',
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        JadwalPeriksa::create([
            'id_dokter' => $request->id_dokter,
            'id_poli' => $request->id_poli,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('jadwal-periksa.index')
                         ->with('success', 'Jadwal periksa berhasil ditambahkan');
    }
}
