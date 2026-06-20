<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fasilitas = [
            ['nama' => 'AC'],
            ['nama' => 'Proyektor'],
            ['nama' => 'Papan Tulis'],
            ['nama' => 'Kursi Lipat'],
            ['nama' => 'Meja Rapat'],
            ['nama' => 'Sound System'],
            ['nama' => 'Wi-Fi'],
            ['nama' => 'Layar Proyektor'],
            ['nama' => 'Pencahayaan yang Baik'],
            ['nama' => 'Ventilasi yang Baik']
        ];

        DB::table('fasilitas')->insert($fasilitas);
    }
}
