<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Annonce;
use App\Models\Classe;
use App\Models\AnneeScolaire;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annonce::with('classe')->orderByDesc('created_at')->get();
        return view('annonces.index', compact('annonces'));
    }

    public function create()
    {
        $classes = Classe::all();
        return view('annonces.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'    => 'required|string|max:255',
            'contenu'  => 'required|string',
            'type'     => 'required|in:info,important,paiement,examen,reunion',
            'classe_id' => 'nullable|exists:classes,id',
        ]);

        $anneeActive = AnneeScolaire::active();

        Annonce::create([
            'titre'             => $request->titre,
            'contenu'           => $request->contenu,
            'type'              => $request->type,
            'classe_id'         => $request->classe_id,
            'annee_scolaire_id' => $anneeActive?->id,
            'user_id'           => auth()->id(),
        ]);

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce publiée avec succès');
    }

    public function destroy($id)
    {
        Annonce::findOrFail($id)->delete();
        return redirect()->route('annonces.index')
            ->with('success', 'Annonce supprimée');
    }
}
