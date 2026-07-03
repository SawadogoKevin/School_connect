<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AnneeScolaire;

class AnneeScolaireSeeder extends Seeder
{
    public function run(): void
    {
        AnneeScolaire::create([
            'libelle'    => '2024-2025',
            'date_debut' => '2024-10-01',
            'date_fin'   => '2025-07-31',
            'active'     => true,
        ]);

        AnneeScolaire::create([
            'libelle'    => '2025-2026',
            'date_debut' => '2025-10-01',
            'date_fin'   => '2026-07-31',
            'active'     => false,
        ]);

        $this->command->info('✅ Années scolaires créées (2024-2025 active)');
    }
}
