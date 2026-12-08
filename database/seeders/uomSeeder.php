<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class uomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $satuan = [
            ['nama_uom' => 'Porsi'],
            ['nama_uom' => 'Pack'],
            ['nama_uom' => 'Pcs'],
            ['nama_uom' => 'Kg'],
            ['nama_uom' => 'Gram'],
            ['nama_uom' => 'Liter'],
            ['nama_uom' => 'Ml'],
            ['nama_uom' => 'Kaleng'],
            ['nama_uom' => 'Botol'],
            ['nama_uom' => 'Toples'],
            ['nama_uom' => 'Box'],
            ['nama_uom' => 'Roll'],
            ['nama_uom' => 'Derijen'],
            ['nama_uom' => 'Unit'],
        ];


        DB::table('unit_of_measurement')->insert($satuan);
    }
}
