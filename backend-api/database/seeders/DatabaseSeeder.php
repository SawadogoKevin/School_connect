<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AnneeScolaireSeeder::class,
            // Après avoir créé des classes et des élèves via l'interface web :
            // php artisan db:seed --class=ParentSeeder
            // php artisan db:seed --class=AbsenceSeeder
            // php artisan db:seed --class=AnnonceSeeder
        ]);
    }
}
