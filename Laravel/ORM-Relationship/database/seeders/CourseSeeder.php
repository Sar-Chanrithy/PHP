<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create(['name' => 'HTML']);
        Course::create(['name' => 'CSS']);
        Course::create(['name' => 'JavaScript']);
        Course::create(['name' => 'React']);
        Course::create(['name' => 'PHP']);
        Course::create(['name' => 'Laravel']);
        Course::create(['name' => 'Python']);
        Course::create(['name' => 'Java']);
        Course::create(['name' => 'MySQL']);
        Course::create(['name' => 'PostgreSQL']);
    }
}