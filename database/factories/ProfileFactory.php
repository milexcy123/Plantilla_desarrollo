<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Profile;


class ProfileFactory extends Factory
{
    protected $model = Profile::class;

   public function definition(): array
{
    return [
        'bio' => $this->faker->paragraph(),
        'phone' => $this->faker->phoneNumber(),
        'address' => $this->faker->address(),
        'user_id' => \App\Models\User::query()->inRandomOrder()->value('id') ?? \App\Models\User::factory(),
    ];
}
}