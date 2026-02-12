<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('r_departments')->insert([
            [
                'department_id' => '1',
                'department_name' => 'Tenka Izumo',
                'department_description' => 'ini poli'
            ],
        ]);
    }
}
