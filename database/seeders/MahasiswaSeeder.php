<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data_mahasiswa = [
            [
                'nim' => '2355202090',
                'nama_lengkap' => 'Muhammad Afan Adi Saputra',
                'kelas' => 'C02',
            ],
            [
                'nim' => '2355202091',
                'nama_lengkap' => 'Dojo Diningrat',
                'kelas' => 'C02',
            
            ],

        ];

        foreach($data_mahasiswa as $mahasiswa) {
            $simpan = Mahasiswa::create ([
                'nim'=> $mahasiswa['nim'],
                'nama_lengkap' => $mahasiswa['nama_lengkap'],
                'kelas' => $mahasiswa['kelas']

            ]);

        }
    }
}
