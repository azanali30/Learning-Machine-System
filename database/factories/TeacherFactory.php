<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    public function definition(): array
    {
        $subjects = ['Mathematics','English','Physics','Chemistry','Biology','Computer Science','History','Geography','Urdu','Islamiat','Economics','Accounting','Statistics','Arts','Physical Education'];

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'subject' => $this->faker->randomElement($subjects),
        ];
    }
}


