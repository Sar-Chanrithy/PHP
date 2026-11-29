<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class CourseStudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::find(1)->courses()->attach([1, 2, 3]);
        Student::find(2)->courses()->attach([2, 3, 4]);
        Student::find(3)->courses()->attach([3, 4, 5]);
        Student::find(4)->courses()->attach([4, 5]);
        Student::find(5)->courses()->attach([5, 6]);
        Student::find(6)->courses()->attach([6, 7]);
        Student::find(7)->courses()->attach([7, 8]);
        Student::find(8)->courses()->attach([8, 9]);
        Student::find(9)->courses()->attach([9, 10]);
        Student::find(10)->courses()->attach([1, 10]);
    }
}