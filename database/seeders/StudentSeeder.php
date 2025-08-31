<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\SchoolClass;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $classes = SchoolClass::all();
        foreach ($classes as $class) {
            Student::factory()->count(20)->create([
                'class_id' => $class->id,
            ]);
        }
    }
}


