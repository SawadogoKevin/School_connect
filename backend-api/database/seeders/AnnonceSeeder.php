<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Annonce;
use App\Models\AnneeScolaire;

class AnnonceSeeder extends Seeder
{
    public function run(): void
    {
        $anneeActive = AnneeScolaire::active();

        Annonce::create([
            'titre'             => "Réunion de parents d'élèves",
            'contenu'           => "Une réunion générale de parents d'élèves se tiendra le samedi 28 juin à 9h dans la cour de l'école. Présence vivement recommandée.",
            'type'              => 'reunion',
            'classe_id'         => null,
            'annee_scolaire_id' => $anneeActive?->id,
        ]);

        Annonce::create([
            'titre'             => 'Échéance de paiement',
            'contenu'           => 'Rappel : la dernière tranche des frais de scolarité doit être réglée avant le 30 juin.',
            'type'              => 'paiement',
            'classe_id'         => null,
            'annee_scolaire_id' => $anneeActive?->id,
        ]);

        Annonce::create([
            'titre'             => 'Examens du 3ème trimestre',
            'contenu'           => 'Les examens du troisième trimestre débuteront le 1er juillet. Le planning détaillé sera affiché la semaine prochaine.',
            'type'              => 'examen',
            'classe_id'         => null,
            'annee_scolaire_id' => $anneeActive?->id,
        ]);

        $this->command->info('✅ Annonces de test créées');
    }
}
