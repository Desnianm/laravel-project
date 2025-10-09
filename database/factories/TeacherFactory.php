<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Subject;
use App\Models\Teacher;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'name'  => $this->faker->name(),
        'gender' => $this->faker->randomElement(['Laki-Laki', 'Perempuan']),
        'alamat' => $this->faker->address(),
        'subject_id' => Subject::factory(),
        'phone' => $this->faker->phoneNumber(),
        
        ];
    }
}
