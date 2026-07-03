<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParentUser;
use App\Models\Eleve;

class ParentSeeder extends Seeder
{
    public function run(): void
    {
        $parent = ParentUser::create([
            'nom'       => 'Ouédraogo',
            'prenom'    => 'Issouf',
            'email'     => 'parent@ecole.com',
            'password'  => bcrypt('password'),
            'telephone' => '+226 70 00 00 00',
        ]);

        $eleves = Eleve::take(2)->get();

        foreach ($eleves as $eleve) {
            $parent->eleves()->attach($eleve->id, ['lien' => 'père']);
        }

        $this->command->info('✅ Parent créé : parent@ecole.com / password');
        $this->command->info('   Lié à ' . $eleves->count() . ' élève(s).');
    }
}
