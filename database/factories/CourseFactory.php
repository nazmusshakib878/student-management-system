<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'syllabus' => $this->faker->sentence(),
            'duration' => $this->faker->randomElement(['3 months', '6 months', '1 year'])
        ];
    }
}
