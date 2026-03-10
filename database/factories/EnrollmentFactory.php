<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enrollment;


class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

   public function definition(): array
{
    return [
        'student_id' => \App\Models\Student::query()->inRandomOrder()->value('id'),
        'course_id' => \App\Models\Course::query()->inRandomOrder()->value('id'),
        'academic_period_id' => \App\Models\AcademicPeriod::query()->inRandomOrder()->value('id'),
        'status' => $this->faker->randomElement(['enrolled', 'dropped', 'completed']),
    ];
}
}