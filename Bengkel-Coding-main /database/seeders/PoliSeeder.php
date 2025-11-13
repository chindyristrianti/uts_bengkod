<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('poli')->insert([
            [
                'nama_poli' => 'Poli Umum',
                'keterangan' => 'Pelayanan kesehatan umum untuk pemeriksaan dan pengobatan dasar.'
            ],
            [
                'nama_poli' => 'Poli Gigi',
                'keterangan' => 'Pelayanan kesehatan gigi dan mulut.'
            ],
            [
                'nama_poli' => 'Poli Anak',
                'keterangan' => 'Pelayanan pemeriksaan dan pengobatan anak-anak.'
            ],
            [
                'nama_poli' => 'Poli Kandungan',
                'keterangan' => 'Pelayanan kebidanan dan kandungan.'
            ],
            [
                'nama_poli' => 'Poli Mata',
                'keterangan' => 'Pelayanan kesehatan mata.'
            ],
            [
                'nama_poli' => 'Poli Kulit & Kelamin',
                'keterangan' => 'Pelayanan perawatan kulit dan kelamin.'
            ],
            [
                'nama_poli' => 'Poli THT',
                'keterangan' => 'Pelayanan Telinga, Hidung, dan Tenggorokan.'
            ],
        ]);
    }
}
