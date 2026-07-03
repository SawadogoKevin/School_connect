<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnneeScolaire;

class AnneeScolaireController extends Controller
{
    public function index()
    {
        $annees = AnneeScolaire::orderByDesc('date_debut')->get();
        $active = AnneeScolaire::active();

        return view('annees_scolaires.index', compact('annees', 'active'));
    }

    public function create()
    {
        return view('annees_scolaires.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle'    => 'required|string|max:20|unique:annees_scolaires,libelle',
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after:date_debut',
        ]);

        AnneeScolaire::create([
            'libelle'    => $request->libelle,
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
            'active'     => false,
        ]);

        return redirect()->route('annees.index')
            ->with('success', 'Année scolaire créée avec succès');
    }

    public function activer($id)
    {
        AnneeScolaire::query()->update(['active' => false]);

        $annee = AnneeScolaire::findOrFail($id);
        $annee->update(['active' => true]);

        return redirect()->route('annees.index')
            ->with('success', "Année scolaire « {$annee->libelle} » activée avec succès !");
    }

    public function edit($id)
    {
        $annee = AnneeScolaire::findOrFail($id);
        return view('annees_scolaires.edit', compact('annee'));
    }

    public function update(Request $request, $id)
    {
        $annee = AnneeScolaire::findOrFail($id);

        $request->validate([
            'libelle'    => 'required|string|max:20|unique:annees_scolaires,libelle,' . $id,
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after:date_debut',
        ]);

        $annee->update([
            'libelle'    => $request->libelle,
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
        ]);

        return redirect()->route('annees.index')
            ->with('success', 'Année scolaire modifiée avec succès');
    }

    public function destroy($id)
    {
        $annee = AnneeScolaire::findOrFail($id);

        if ($annee->active) {
            return redirect()->route('annees.index')
                ->with('error', 'Impossible de supprimer l\'année scolaire active');
        }

        $annee->delete();

        return redirect()->route('annees.index')
            ->with('success', 'Année scolaire supprimée');
    }
}
