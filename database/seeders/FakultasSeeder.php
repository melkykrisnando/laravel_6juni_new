<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fakultas = [
            [
                'nama_fakultas' => 'Fakultas Ilmu Komputer',
                'nama_dekan' => 'Dr. Ir. H. Agus Suryanto, M.Kom',
            ],
            [
                'nama_fakultas' => 'Fakultas Ekonomi',
                'nama_dekan' => 'Dr. Ir. H. Budi Santoso, M.Ec',
            ],
            [
                'nama_fakultas' => 'Fakultas Teknik',
                'nama_dekan' => 'Dr. Ir. H. Siti Nurhayati, M.T',
            ]
        ];

        Foreach ($fakultas as $data) {
            Fakultas::create($data);
        }
    }
}