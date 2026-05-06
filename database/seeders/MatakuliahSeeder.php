<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Matakuliah;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data_matakuliah = [
            [
                'kode_mk' => '301',
                'nama_mk' => 'Pemograman Mobile',
                'sks' => '3',
                'semester'=> '6',
            ],
            [
                'kode_mk' => '302',
                'nama_mk' => 'Desain Grafis',
                'sks' => '2',
                'semester'=> '6',
            
            ],

        ];

        foreach($data_matakuliah as $matakuliah) {
            $simpan = Matakuliah::create ([
                'kode_mk'=> $matakuliah['kode_mk'],
                'nama_mk' => $matakuliah['nama_mk'],
                'sks' => $matakuliah['sks'],
                'semester' => $matakuliah['semester'],



            ]);

        }
    }
}