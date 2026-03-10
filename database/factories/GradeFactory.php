<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Grade;


class GradeFactory extends Factory
{
    protected $model = Grade::class;

   public function definition(): array
{
    return [
        'title' => $this->faker->sentence(2),
        'score' => $this->faker->randomFloat(1, 0, 5),
        'weight' => $this->faker->numberBetween(10, 40),
        
        'evaluation_date' => $this->faker->date(), 
        'enrollment_id' => \App\Models\Enrollment::query()->inRandomOrder()->value('id'),
    ];
}
}