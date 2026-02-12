<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('r_doctors')->insert([
            [
                'doctor_id' => '1',
                'name' => 'Izumo',
                'gender' => 'F',
                'phone_number' => '082167361736',
                'address' => 'kpmelayu, south jakarta',
                'email' => 'izumo@example.com',
                'bio' => 'satria gf'
            ],
        ]);
    }
}
