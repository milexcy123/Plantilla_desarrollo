<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\AcademicPeriod;

class AcademicPeriodFactory extends Factory
{
    protected $model = AcademicPeriod::class;

    public function definition()
    {
        return [
            'name' => $this->faker->unique()->word . ' 2026',
            'status' => 'active',  
            'start_date' => $this->faker->date(),
            'end_date' => $this->faker->date(),
        ];
    }
}