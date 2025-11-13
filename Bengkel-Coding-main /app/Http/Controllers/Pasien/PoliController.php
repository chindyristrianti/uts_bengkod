<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    // Halaman daftar poli pasien
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwals = JadwalPeriksa::with('dokter.poli')->get();

        return view('pasien.daftar', compact('user', 'polis', 'jadwals'));
    }

    // Simpan data pendaftaran pasien ke poli
    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
            'id_pasien' => 'required|exists:users,id',
        ]);

        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $request->id_jadwal)->count();

        DaftarPoli::create([
            'id_pasien' => $request->id_pasien,
            'id_jadwal' => $request->id_jadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()->back()
            ->with('message', 'Berhasil mendaftar ke poli!')
            ->with('type', 'success');
    }

    // 🔥 Tambahan: ambil jadwal berdasarkan poli (AJAX)
    public function getJadwalByPoli($poliId)
    {
        $jadwals = JadwalPeriksa::whereHas('dokter', function ($query) use ($poliId) {
            $query->where('id_poli', $poliId);
        })
            ->with('dokter')
            ->get(['id', 'hari', 'jam_mulai', 'jam_selesai']);

        return response()->json($jadwals);
    }
}
