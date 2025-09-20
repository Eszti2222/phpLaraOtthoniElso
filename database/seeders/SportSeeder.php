<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('orszagok')->insert([
            ['nev' => 'Magyarország'],
            ['nev' => 'Spanyolország'],
        ]);
    
        DB::table('csapatok')->insert([
            ['nev' => 'Fradi', 'orszag_id' => 1],
            ['nev' => 'Barcelona', 'orszag_id' => 2],
        ]);
    
        DB::table('felhasznalok')->insert([
            ['nev' => 'Kiss Péter', 'email' => 'peter@example.com', 'csapat_id' => 1],
            ['nev' => 'Nagy Anna', 'email' => 'anna@example.com', 'csapat_id' => 2],
        ]);
    }
    
}
