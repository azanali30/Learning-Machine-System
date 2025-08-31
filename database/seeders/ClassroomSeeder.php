<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classroom;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        $classes = ['Class 1', 'Class 2', 'Class 3', 'Class 4'];

        foreach ($classes as $class) {
            Classroom::create(['name' => $class]);
        }
    }
}

