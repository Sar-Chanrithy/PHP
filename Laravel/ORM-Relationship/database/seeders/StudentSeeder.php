<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create(['name' => 'Dara']);
        Student::create(['name' => 'Rithy']);
        Student::create(['name' => 'Sokha']);
        Student::create(['name' => 'Bopha']);
        Student::create(['name' => 'Visal']);
        Student::create(['name' => 'Nita']);
        Student::create(['name' => 'Vanna']);
        Student::create(['name' => 'Sopheak']);
        Student::create(['name' => 'Piseth']);
        Student::create(['name' => 'Sreyneang']);
    }
}