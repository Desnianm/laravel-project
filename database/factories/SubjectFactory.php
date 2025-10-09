<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Subject;
use App\Models\Teacher;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         return [
            'name' => $this->faker->unique()->randomElement([
                'Mobile Development',
                'Web Development',
                'Desktop App Development',
                'Informatika',            
                'Iot',            
            ]),
            'description' => $this->faker->sentence(6,true),
        ];
    }
}
