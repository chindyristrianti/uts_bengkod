<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Poli;
use App\Models\JadwalPeriksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = User::where('role', 'pasien')->with('poli')->get();
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
        ]);

        return redirect()->route('pasien.index')->with('message', 'Data Pasien berhasil ditambah!')->with('type', 'success');
    }

    public function edit(User $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp,' . $pasien->id,
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|unique:users,email,' . $pasien->id,
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $pasien->update($updateData);

        return redirect()->route('pasien.index')
            ->with('message', 'Data Pasien Berhasil diupdate!')
            ->with('type', 'success');
    }

    public function destroy(User $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')
            ->with('message', 'Data Pasien Berhasil dihapus!')
            ->with('type', 'success');
    }

    // =======================
    // TAMBAHAN UNTUK HALAMAN PASIEN/DAFTAR POLI
    // =======================

    public function daftar()
    {
        $user = auth()->user(); // pasien login
        $polis = Poli::all(); // semua poli
        $jadwals = JadwalPeriksa::with('dokter.poli')->get(); // semua jadwal periksa

        return view('pasien.daftar', compact('user', 'polis', 'jadwals'));
    }

    public function daftarStore(Request $request)
    {
        $request->validate([
            'no_rm' => 'required',
            'poli_id' => 'required',
            'jadwal' => 'required',
            'keluhan' => 'required',
        ]);

        // Simpan data pendaftaran di sini
        // Contoh (buat model Pendaftaran kalau belum ada):
        // Pendaftaran::create([
        //     'no_rm' => $request->no_rm,
        //     'poli_id' => $request->poli_id,
        //     'jadwal_id' => $request->jadwal,
        //     'keluhan' => $request->keluhan,
        // ]);

        return redirect()->back()->with('success', 'Berhasil daftar poli!');
    }

    // API AJAX untuk ambil jadwal berdasarkan poli
    public function getJadwalByPoli($poli_id)
    {
        $jadwals = JadwalPeriksa::whereHas('dokter', function ($query) use ($poli_id) {
            $query->where('id_poli', $poli_id);
        })->with('dokter')->get();

        return response()->json($jadwals);
    }
}
