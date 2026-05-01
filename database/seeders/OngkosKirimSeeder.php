<?php

namespace Database\Seeders;

use App\Models\OngkosKirim;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OngkosKirimSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        OngkosKirim::create([

                'nama_ongkir' => 'Sumatera Barat',
                'ongkir' => 20000,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        OngkosKirim::create(
            [
            'nama_ongkir' => 'Luar Sumatera Barat',
            'ongkir' => 40000,
            'created_at' => now(),
            'updated_at' => now(),
            ]
        );

    }
}
