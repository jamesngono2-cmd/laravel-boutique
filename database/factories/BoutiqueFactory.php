<?php

namespace Database\Factories;

use App\Models\Boutique;
use Illuminate\Database\Eloquent\Factories\Factory;

class BoutiqueFactory extends Factory
{
    protected $model = Boutique::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company,
            'localisation' => $this->faker->city,
            'description' => $this->faker->sentence,
        ];
    }
}
