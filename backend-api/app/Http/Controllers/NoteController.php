<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Classe;
use App\Models\Note;
use App\Models\AnneeScolaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function index()
    {
        $enseignant  = Auth::user();
        $classe      = $enseignant->classe;
        $anneeActive = AnneeScolaire::active();

        if (!$classe) {
            return back()->with('error', 'Aucune classe ne vous est affectée');
        }

        if (!$anneeActive) {
            return back()->with('error', 'Aucune année scolaire active. Contactez le gestionnaire.');
        }

        $classes = Classe::where('id', $classe->id)->get();

        $notes = Note::whereHas('eleve', function ($query) use ($classe) {
                        $query->whereNull('deleted_at')->where('classe_id', $classe->id);
                    })
                    ->where('annee_scolaire_id', $anneeActive->id)
                    ->with('eleve')
                    ->get();

        return view('notes.index', compact('notes', 'classes', 'anneeActive'));
    }

    public function create()
    {
        $enseignant  = Auth::user();
        $anneeActive = AnneeScolaire::active();

        if (!$enseignant->classe) {
            abort(403, 'Aucune classe assignée');
        }

        if (!$anneeActive) {
            return back()->with('error', 'Aucune année scolaire active.');
        }

        $classe   = $enseignant->classe;
        $eleves   = $classe->eleves()->where('annee_scolaire_id', $anneeActive->id)->get();
        $matieres = $classe->matieres ?? [];

        return view('notes.create', compact('classe', 'eleves', 'matieres', 'anneeActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matiere_id' => 'required',
            'trimestre'  => 'required',
            'notes'      => 'required|array',
        ]);

        $user        = auth()->user();
        $classe      = $user->classe;
        $anneeActive = AnneeScolaire::active();

        if (!$classe) {
            abort(403, 'Aucune classe assignée');
        }

        if (!$anneeActive) {
            return back()->with('error', 'Aucune année scolaire active.');
        }

        $existe = Note::where('matiere_id', $request->matiere_id)
            ->where('trimestre', $request->trimestre)
            ->where('annee_scolaire_id', $anneeActive->id)
            ->whereIn('eleve_id', array_keys($request->notes))
            ->exists();

        if ($existe) {
            return back()->with('error', '❌ Des notes existent déjà pour cette matière et ce trimestre dans l\'année ' . $anneeActive->libelle);
        }

        foreach ($request->notes as $eleve_id => $note) {
            if ($note === null) continue;

            Note::create([
                'eleve_id'          => $eleve_id,
                'matiere_id'        => $request->matiere_id,
                'trimestre'         => $request->trimestre,
                'note'              => $note,
                'annee_scolaire_id' => $anneeActive->id,
            ]);
        }

        return redirect()->route('notes.index')->with('success', 'Notes enregistrées avec succès');
    }

    public function show(string $id) {}

    public function edit($id)
    {
        $enseignant = auth()->user();

        if (!$enseignant->classe) {
            abort(403);
        }

        $classe   = $enseignant->classe;
        $matieres = $classe->matieres;

        return view('notes.edit', compact('classe', 'matieres'));
    }

    public function editGroup()
    {
        $enseignant = Auth::user();
        $classe     = $enseignant->classe;
        $eleves     = $classe->eleves()->with('notes')->get();

        return view('notes.edit', compact('eleves'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'eleve_id'   => 'required',
            'matiere_id' => 'required',
            'note'       => 'required|numeric|min:0|max:20',
            'trimestre'  => 'required|in:1,2,3',
        ]);

        $note = Note::findOrFail($id);

        $note->update([
            'eleve_id'   => $request->eleve_id,
            'matiere_id' => $request->matiere_id,
            'note'       => $request->note,
            'trimestre'  => $request->trimestre,
        ]);

        return redirect()->route('notes.index')
            ->with('success', 'Note mise à jour avec succès');
    }

    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Note supprimée avec succès');
    }

    public function storeForm(Request $request)
    {
        $eleves  = Eleve::where('classe_id', $request->classe_id)->get();
        $matiere = Matiere::findOrFail($request->matiere_id);

        return view('notes.saisie', [
            'eleves'    => $eleves,
            'matiere'   => $matiere,
            'trimestre' => $request->trimestre,
        ]);
    }

    public function releve($classe_id)
    {
        $anneeActive = AnneeScolaire::active();
        $classe      = Classe::findOrFail($classe_id);
        $matieres    = Matiere::where('classe_id', $classe_id)->get();

        $eleves = Eleve::where('classe_id', $classe_id)
                    ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                    ->with(['notes' => function ($q) use ($anneeActive) {
                        $q->with('matiere');
                        if ($anneeActive) $q->where('annee_scolaire_id', $anneeActive->id);
                    }])
                    ->get();

        return view('notes.releve', compact('classe', 'matieres', 'eleves', 'anneeActive'));
    }

    public function getNotesExistantes($classe_id, $matiere_id, $trimestre)
    {
        $user        = auth()->user();
        $anneeActive = AnneeScolaire::active();

        if ($user->classe->id != $classe_id) {
            abort(403, 'Accès refusé');
        }

        $eleves   = Eleve::where('classe_id', $classe_id)->get();
        $reponse  = [];

        foreach ($eleves as $eleve) {
            $noteExistante = Note::where('eleve_id', $eleve->id)
                ->where('matiere_id', $matiere_id)
                ->where('trimestre', $trimestre)
                ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                ->first();

            $reponse[] = [
                'id'            => $eleve->id,
                'nom'           => $eleve->nom,
                'prenom'        => $eleve->prenom,
                'note_existante' => $noteExistante ? $noteExistante->note : null,
            ];
        }

        return response()->json($reponse);
    }

    public function updateGrouped(Request $request)
    {
        $enseignant  = auth()->user();
        $anneeActive = AnneeScolaire::active();

        if (!$enseignant->classe) {
            abort(403, 'Aucune classe assignée');
        }

        $classeId = $enseignant->classe->id;

        $request->validate([
            'matiere_id' => 'required|exists:matieres,id',
            'trimestre'  => 'required|in:1,2,3',
            'notes'      => 'required|array',
            'notes.*'    => 'nullable|numeric|min:0|max:20',
        ]);

        foreach ($request->notes as $eleve_id => $note) {
            $eleve = Eleve::where('id', $eleve_id)->where('classe_id', $classeId)->first();

            if (!$eleve) continue;

            if ($note === null || $note === '') {
                Note::where([
                    'eleve_id'          => $eleve_id,
                    'matiere_id'        => $request->matiere_id,
                    'trimestre'         => $request->trimestre,
                    'annee_scolaire_id' => $anneeActive ? $anneeActive->id : null,
                ])->delete();
                continue;
            }

           /* Note::updateOrCreate(
                [
                    'eleve_id'          => $eleve_id,
                    'matiere_id'        => $request->matiere_id,
                    'trimestre'         => $request->trimestre,
                    'annee_scolaire_id' => $anneeActive ? $anneeActive->id : null,
                ],
                ['note' => $note]
            );*/

            $noteExistante = Note::where([
                'eleve_id'          => $eleve_id,
                'matiere_id'        => $request->matiere_id,
                'trimestre'         => $request->trimestre,
                'annee_scolaire_id' => $anneeActive ? $anneeActive->id : null,
            ])->first();
            
            if ($noteExistante) {
                $noteExistante->update([
                    'note' => $note
                ]);
            }
        }

        return redirect()->route('notes.index')->with('success', 'Les notes ont été mises à jour avec succès ✅');
    }

    public function bulletin($id)
    {
        $anneeActive = AnneeScolaire::active();
        $eleve       = Eleve::findOrFail($id);
        $classe      = $eleve->classe;

        $eleves = Eleve::where('classe_id', $classe->id)
                    ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                    ->get();

        $classement = [];

        foreach ($eleves as $e) {
            $notes = Note::where('eleve_id', $e->id)
                        ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                        ->with('matiere')
                        ->get();

            $total     = 0;
            $coefTotal = 0;

            foreach ($notes as $note) {
                $coef       = $note->matiere->coefficient ?? 1;
                $total      += $note->note * $coef;
                $coefTotal  += $coef;
            }

            $moyenne = $coefTotal > 0 ? ($total / $coefTotal) / 2 : 0;

            $classement[] = ['eleve_id' => $e->id, 'moyenne' => $moyenne];
        }

        usort($classement, fn($a, $b) => $b['moyenne'] <=> $a['moyenne']);

        $rang = 0;
        foreach ($classement as $index => $c) {
            if ($c['eleve_id'] == $eleve->id) {
                $rang = $index + 1;
                break;
            }
        }

        $notes = Note::where('eleve_id', $id)
                    ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                    ->with('matiere')
                    ->get();

        return view('notes.bulletin', compact('eleve', 'classe', 'notes', 'rang', 'anneeActive'));
    }

    public function bulletinPDF($eleve_id)
    {
        $anneeActive = AnneeScolaire::active();
        $eleve       = Eleve::with('classe')->findOrFail($eleve_id);
        $classe      = $eleve->classe;

        $eleves = Eleve::where('classe_id', $classe->id)
                    ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                    ->get();

        $classement = [];

        foreach ($eleves as $e) {
            $notes = Note::where('eleve_id', $e->id)
                        ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                        ->with('matiere')
                        ->get();

            $total = 0; $coefTotal = 0;
            foreach ($notes as $note) {
                $coef       = $note->matiere->coefficient ?? 1;
                $total      += $note->note * $coef;
                $coefTotal  += $coef;
            }

            $classement[] = ['eleve_id' => $e->id, 'moyenne' => $coefTotal > 0 ? ($total / $coefTotal) / 2 : 0];
        }

        usort($classement, fn($a, $b) => $b['moyenne'] <=> $a['moyenne']);

        $rang = 0;
        foreach ($classement as $index => $c) {
            if ($c['eleve_id'] == $eleve->id) { $rang = $index + 1; break; }
        }

        $notes = Note::where('eleve_id', $eleve_id)
                    ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                    ->with('matiere')
                    ->get();

        $pdf = Pdf::loadView('notes.bulletin', compact('eleve', 'classe', 'notes', 'rang', 'anneeActive'));

        return $pdf->download('bulletin_' . $eleve->nom . '.pdf');
    }

    public function choisirClasse()
    {
        $classes = Classe::all();
        return view('notes.choisir_classe', compact('classes'));
    }

    public function bulletinsParClasse($id)
    {
        $anneeActive = AnneeScolaire::active();
        $classe      = Classe::with('eleves')->findOrFail($id);

        return view('notes.bulletins_classe', compact('classe', 'anneeActive'));
    }

    public function bulletinsClassePDF($id)
    {
        $anneeActive = AnneeScolaire::active();
        $classe      = Classe::with('eleves')->findOrFail($id);
        $bulletins   = [];

        foreach ($classe->eleves as $eleve) {
            $notes = Note::with('matiere')
                ->where('eleve_id', $eleve->id)
                ->when($anneeActive, fn($q) => $q->where('annee_scolaire_id', $anneeActive->id))
                ->get();

            $total = 0; $coefTotal = 0;
            foreach ($notes as $note) {
                $coef      = $note->matiere->coefficient ?? 1;
                $total     += $note->note * $coef;
                $coefTotal += $coef;
            }

            $bulletins[] = [
                'eleve'   => $eleve,
                'notes'   => $notes,
                'moyenne' => $coefTotal > 0 ? ($total / $coefTotal) / 2 : 0,
            ];
        }

        usort($bulletins, fn($a, $b) => $b['moyenne'] <=> $a['moyenne']);

        foreach ($bulletins as $index => $b) {
            $bulletins[$index]['rang'] = $index + 1;
        }

        $pdf = Pdf::loadView('notes.bulletins_pdf', compact('classe', 'bulletins', 'anneeActive'));

        return $pdf->download('bulletins_classe_' . $classe->nom . '.pdf');
    }
}
