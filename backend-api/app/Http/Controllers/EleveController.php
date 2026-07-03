<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Eleve;
use App\Models\Classe;
use App\Models\AnneeScolaire;

class EleveController extends Controller
{
    public function index(Request $request)
    {
        $classes = Classe::all();
        $annees  = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeActive = AnneeScolaire::active();

        $classe_id  = $request->classe_id;
        $annee_id   = $request->annee_id ?? ($anneeActive ? $anneeActive->id : null);

        $query = Eleve::with('classe', 'anneeScolaire');

        if ($annee_id) {
            $query->where('annee_scolaire_id', $annee_id);
        }

        if ($classe_id) {
            $query->where('classe_id', $classe_id);
        }

        $eleves = $query->get();

        return view('eleves.index', compact('eleves', 'classes', 'classe_id', 'annees', 'annee_id', 'anneeActive'));
    }

    public function create()
    {
        $classes = Classe::all();
        $anneeActive = AnneeScolaire::active();

        return view('eleves.create', compact('classes', 'anneeActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'               => 'required',
            'prenom'            => 'required',
            'date_naissance'    => 'required',
            'classe_id'         => 'required',
            'photo'             => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $anneeActive = AnneeScolaire::active();

        if (!$anneeActive) {
            return back()->with('error', 'Aucune année scolaire active. Veuillez en activer une.');
        }

        $photoPath = $request->file('photo')->store('eleves', 'public');

        $matricule = 'ELV-' . date('Y') . '-' . str_pad((Eleve::withTrashed()->max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT);

        Eleve::create([
            'matricule'         => $matricule,
            'nom'               => $request->nom,
            'prenom'            => $request->prenom,
            'date_naissance'    => $request->date_naissance,
            'classe_id'         => $request->classe_id,
            'photo'             => $photoPath,
            'annee_scolaire_id' => $anneeActive->id,
        ]);

        return redirect()->route('eleves.index')
            ->with('success', 'Élève ajouté avec succès pour l\'année ' . $anneeActive->libelle);
    }

    public function edit($id)
    {
        $eleve   = Eleve::findOrFail($id);
        $classes = Classe::all();
        $annees  = AnneeScolaire::all();

        return view('eleves.edit', compact('eleve', 'classes', 'annees'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom'            => 'required',
            'prenom'         => 'required',
            'date_naissance' => 'required',
            'classe_id'      => 'required',
            'photo'          => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $eleve = Eleve::findOrFail($id);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('eleves', 'public');
            $eleve->photo = $photoPath;
        }

        $eleve->update([
            'nom'            => $request->nom,
            'prenom'         => $request->prenom,
            'date_naissance' => $request->date_naissance,
            'classe_id'      => $request->classe_id,
            'photo'          => $eleve->photo,
        ]);

        return redirect()->route('eleves.index')
            ->with('success', 'Élève modifié avec succès');
    }

    public function destroy($id)
    {
        $eleve = Eleve::findOrFail($id);
        $eleve->delete();

        return redirect()->route('eleves.index')
            ->with('success', 'Élève supprimé avec succès');
    }
}
