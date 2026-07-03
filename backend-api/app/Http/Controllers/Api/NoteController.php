<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matiere;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request, $eleveId)
    {
        $eleve = $request->user()->eleves()->where('eleves.id', $eleveId)->first();

        if (!$eleve) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        $trimestre = (int) $request->query('trimestre', 1);
        $matieres  = Matiere::where('classe_id', $eleve->classe_id)->get();
        $notes     = $eleve->notes()->where('trimestre', $trimestre)->get()->keyBy('matiere_id');

        $resultat = $matieres->map(fn($m) => [
            'matiere_id'  => $m->id,
            'matiere'     => $m->nom,
            'coefficient' => $m->coefficient,
            'note'        => $notes->get($m->id)?->note,
        ]);

        return response()->json([
            'success'           => true,
            'trimestre'         => $trimestre,
            'matieres'          => $resultat,
            'moyenne_trimestre' => $eleve->moyenne($trimestre),
        ]);
    }

    public function moyennesAnnuelles(Request $request, $eleveId)
    {
        $eleve = $request->user()->eleves()->where('eleves.id', $eleveId)->first();

        if (!$eleve) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        return response()->json([
            'success'  => true,
            'moyennes' => [
                'trimestre_1' => $eleve->moyenne(1),
                'trimestre_2' => $eleve->moyenne(2),
                'trimestre_3' => $eleve->moyenne(3),
            ],
        ]);
    }
}
