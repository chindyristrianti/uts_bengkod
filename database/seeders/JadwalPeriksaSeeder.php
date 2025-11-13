<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JadwalPeriksa;

class JadwalPeriksaSeeder extends Seeder
{
    public function run(): void
    {
        $jadwals = [
            [
                'id_dokter' => 1,
                'hari' => 'Senin',
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '12:00:00',
            ],
            [
                'id_dokter' => 1,
                'hari' => 'Rabu',
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '17:00:00',
            ],
            [
                'id_dokter' => 2,
                'hari' => 'Jumat',
                'jam_mulai' => '09:00:00',
                'jam_selesai' => '13:00:00',
            ],
        ];

        foreach ($jadwals as $jadwal) {
            JadwalPeriksa::create($jadwal);
        }
    }
}
