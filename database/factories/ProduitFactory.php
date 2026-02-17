<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Faker\Generator as Faker;
use App\Models\Boutique;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produit>
 */
class ProduitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->name(),
            'prix' => $this->faker->randomFloat(5, 1, 100),
            'remise' => $this->faker->randomFloat(5, 1, 100),
            'description' => $this->faker->text(),
            'quantite' => $this->faker->randomFloat(5, 1, 100),
            'boutique_id' => Boutique::factory(),
            'categorie_id' => Categorie::factory(),
            'user_id' => \App\Models\User::factory(),

        ];
    }
}
