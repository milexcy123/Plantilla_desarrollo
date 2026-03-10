<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;


class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
{
    return [
    'name' => $this->faker->sentence(3),
    'code' => $this->faker->unique()->bothify('??-####'),
    'description' => $this->faker->paragraph(),
    'credits' => $this->faker->numberBetween(1, 5),
    'teacher_id' => \App\Models\Teacher::query()->inRandomOrder()->value('id'),
    'academic_period_id' => \App\Models\AcademicPeriod::query()->inRandomOrder()->value('id'),
    'faculty_id' => \App\Models\Faculty::query()->inRandomOrder()->value('id'),
    'capacity' => $this->faker->numberBetween(15, 40),
    'status' => 'active',
];
}
}