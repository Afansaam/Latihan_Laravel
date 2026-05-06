<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Nilai;

class NilaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data_nilai = [
            [
                'nilai_id' => '001',
                'kode_mk' => '301',
                'nilai_angka' => 90,
                'nilai_huruf' => 'A',
            ],
            [
                'nilai_id' => '002',
                'kode_mk' => '302',
                'nilai_angka' => 85,
                'nilai_huruf' => 'B',
            ],
        ];

        foreach($data_nilai as $nilai) {
            $simpan = Nilai::create ([
                'nilai_id'=> $nilai['nilai_id'],
                'kode_mk' => $nilai['kode_mk'],
                'nilai_angka' => $nilai['nilai_angka'],
                'nilai_huruf' => $nilai['nilai_huruf'],
            ]);
        }
    }
}
