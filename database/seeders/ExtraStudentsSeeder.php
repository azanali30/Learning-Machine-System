<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\SchoolClass;

class ExtraStudentsSeeder extends Seeder
{
    /**
     * Add additional students across all classes.
     */
    public function run(): void
    {
        $perClass = 10; // number of additional students per class

        $classes = SchoolClass::all();
        foreach ($classes as $class) {
            Student::factory()->count($perClass)->create([
                'class_id' => $class->id,
            ]);
        }
    }
}


