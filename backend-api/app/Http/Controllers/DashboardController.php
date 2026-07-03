<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Classe;
use App\Models\Paiement;
use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $anneeActive = AnneeScolaire::active();

        $totalAttendu = DB::table('eleves')
            ->join('classes', 'eleves.classe_id', '=', 'classes.id')
            ->whereNull('eleves.deleted_at')
            ->when($anneeActive, fn($q) => $q->where('eleves.annee_scolaire_id', $anneeActive->id))
            ->sum('classes.frais_scolarite');

        $totalPaye = Paiement::when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
            ->sum('montant');

        $reste = $totalAttendu - $totalPaye;

        $classes     = Classe::with('eleves.notes.matiere')->get();
        $classements = [];

        foreach ($classes as $classe) {
            $classement = $classe->eleves->map(function ($eleve) use ($anneeActive) {
                $notes = $anneeActive
                    ? $eleve->notes->where('annee_scolaire_id', $anneeActive->id)
                    : $eleve->notes;

                $total     = 0;
                $coefTotal = 0;

                foreach ($notes as $note) {
                    $coef       = $note->matiere->coefficient ?? 1;
                    $total      += $note->note * $coef;
                    $coefTotal  += $coef;
                }

                $moyenne = $coefTotal > 0 ? $total / $coefTotal : 0;

                return ['eleve' => $eleve, 'moyenne' => $moyenne];
            })
            ->sortByDesc('moyenne')
            ->values();

            $classements[] = ['classe' => $classe, 'eleves' => $classement];
        }

        $impayesTotal = Eleve::with('classe')
            ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
            ->doesntHave('paiements')
            ->get();

        $impayesPartiels = Eleve::with('paiements', 'classe')
            ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
            ->get()
            ->filter(function ($eleve) {
                $totalPaye = $eleve->paiements->sum('montant');
                $frais     = $eleve->classe->frais_scolarite ?? 0;
                return $totalPaye > 0 && $totalPaye < $frais;
            });

        return view('dashboard', compact(
            'totalAttendu',
            'totalPaye',
            'reste',
            'classements',
            'impayesTotal',
            'impayesPartiels',
            'anneeActive'
        ));
    }
}
