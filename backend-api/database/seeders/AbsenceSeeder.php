<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Absence;
use App\Models\Eleve;
use App\Models\AnneeScolaire;

class AbsenceSeeder extends Seeder
{
    public function run(): void
    {
        $anneeActive = AnneeScolaire::active();
        $eleves = Eleve::take(2)->get();

        foreach ($eleves as $eleve) {
            Absence::create([
                'eleve_id'          => $eleve->id,
                'annee_scolaire_id' => $anneeActive?->id,
                'date_absence'      => now()->subDays(10),
                'motif'             => 'Maladie',
                'justifiee'         => true,
            ]);

            Absence::create([
                'eleve_id'          => $eleve->id,
                'annee_scolaire_id' => $anneeActive?->id,
                'date_absence'      => now()->subDays(3),
                'motif'             => null,
                'justifiee'         => false,
            ]);
        }

        $this->command->info('✅ Absences de test créées');
    }
}
