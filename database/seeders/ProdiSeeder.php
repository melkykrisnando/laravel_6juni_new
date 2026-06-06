<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prodi = [
            [
                "nama_prodi" => "Teknik Informatika",
                "nama_kaprodi" => "Dr. Ir. H. Agus Suryanto, M.Kom",
                "alias_prodi" => "TI",
            ],
            [
                "nama_prodi" => "Sistem Informasi",
                "nama_kaprodi" => "Dr. Ir. H. Agus Suryanto, M.Kom",
                "alias_prodi" => "SI",
            ],
            [
                "nama_prodi" => "Manajemen",
                "nama_kaprodi" => "Dr. Ir. H. Budi Santoso, M.Ec",
                "alias_prodi" => "MNG",
                
            ]
        ];

        Foreach ($prodi as $data) {
            $data["fakultas_id"] = Fakultas::inRandomOrder()->first()->id;
            Prodi::create($data);
        }
    }
}
