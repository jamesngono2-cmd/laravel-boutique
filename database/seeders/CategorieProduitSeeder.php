<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class CategorieProduitSeeder extends Seeder
{
    public function run(): void
    {
        Categorie::factory()
            ->has(Produit::factory()->count(4))
            ->count(10)
            ->create();
        Categorie::firstOrCreate(
            ['nom' => 'in', 'type' => 'service'],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }
}
