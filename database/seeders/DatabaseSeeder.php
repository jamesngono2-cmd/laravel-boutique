<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {


        $this->call([
            UserSeeder::class,
            BoutiqueSeeder::class,
            CategorieProduitSeeder::class,
        ]);

        $this->command->info('✅ Tous les seeders ont été exécutés avec succès.');
        $this->command->info('✅ Utilisateurs générés.');


    }

}
