<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\Note;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    public function mesEnfants(Request $request)
    {
        $parent = $request->user();
        $eleves = $parent->eleves()->with('classe', 'anneeScolaire')->get();

        return response()->json([
            'success' => true,
            'eleves'  => $eleves->map(fn($e) => $this->formatEleve($e)),
        ]);
    }

    public function dashboard(Request $request, $eleveId)
    {
        $eleve = $this->getEleveAutorise($request, $eleveId);

        if (!$eleve) {
            return response()->json(['success' => false, 'message' => 'Élève introuvable ou non autorisé'], 403);
        }

        $trimestre     = (int) $request->query('trimestre', 1);
        $moyenne       = $eleve->moyenne($trimestre);
        $rangInfo      = $eleve->rang($trimestre);

        $dernieresNotes = $eleve->notes()
            ->with('matiere')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn($n) => [
                'id'        => $n->id,
                'matiere'   => $n->matiere->nom ?? '—',
                'note'      => $n->note,
                'trimestre' => $n->trimestre,
                'date'      => $n->created_at->format('d/m/Y'),
            ]);

        return response()->json([
            'success'          => true,
            'eleve'            => $this->formatEleve($eleve),
            'moyenne_generale' => $moyenne,
            'rang'             => $rangInfo['rang'],
            'total_eleves'     => $rangInfo['total_eleves'],
            'trimestre'        => $trimestre,
            'dernieres_notes'  => $dernieresNotes,
        ]);
    }

    public function ajouterEnfant(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string',
        ]);

        $parent = $request->user();

        $eleve = Eleve::where('matricule', $request->matricule)->first();

        if (!$eleve) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun élève ne correspond à ce matricule.',
            ], 404);
        }

        if ($parent->eleves()->where('eleves.id', $eleve->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cet enfant est déjà lié à votre compte.',
            ], 409);
        }

        $parent->eleves()->attach($eleve->id, ['lien' => 'parent']);

        return response()->json([
            'success' => true,
            'message' => 'Enfant ajouté avec succès',
            'eleve'   => $this->formatEleve($eleve->fresh(['classe', 'anneeScolaire'])),
        ]);
    }

    private function getEleveAutorise(Request $request, $eleveId)
    {
        return $request->user()->eleves()->where('eleves.id', $eleveId)->with('classe', 'anneeScolaire')->first();
    }

    private function formatEleve(Eleve $e): array
    {
        return [
            'id'             => $e->id,
            'matricule'      => $e->matricule,
            'nom'            => $e->nom,
            'prenom'         => $e->prenom,
            'date_naissance' => $e->date_naissance,
            'photo'          => $e->photo ? asset('storage/' . $e->photo) : null,
            'classe'         => $e->classe->nom ?? '—',
            'classe_id'      => $e->classe_id,
            'annee_scolaire' => $e->anneeScolaire->libelle ?? '—',
        ];
    }
}
