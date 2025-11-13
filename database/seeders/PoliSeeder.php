<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poli;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        $polis = [
            ['nama_poli' => 'Poli Umum', 'keterangan' => 'Menangani pemeriksaan umum dan ringan'],
            ['nama_poli' => 'Poli Gigi', 'keterangan' => 'Pelayanan kesehatan gigi dan mulut'],
            ['nama_poli' => 'Poli Anak', 'keterangan' => 'Pemeriksaan dan pengobatan anak-anak'],
            ['nama_poli' => 'Poli Kandungan', 'keterangan' => 'Pelayanan kehamilan dan reproduksi'],
            ['nama_poli' => 'Poli Mata', 'keterangan' => 'Pemeriksaan dan pengobatan mata'],
            ['nama_poli' => 'Poli THT', 'keterangan' => 'Menangani telinga, hidung, dan tenggorokan'],
            ['nama_poli' => 'Poli Kulit', 'keterangan' => 'Menangani penyakit kulit dan kelamin'],
        ];

        foreach ($polis as $poli) {
            Poli::create($poli);
        }
    }
}
