<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    public function index(Request $request)
    {
        $parent      = $request->user();
        $classeIds   = $parent->eleves()->pluck('eleves.classe_id')->unique()->filter()->values();
        $anneeActive = AnneeScolaire::active();

        $annonces = Annonce::where(function ($q) use ($classeIds) {
                $q->whereNull('classe_id')->orWhereIn('classe_id', $classeIds);
            })
            ->when($anneeActive, fn($q) => $q->where(
                fn($q2) => $q2->where('annee_scolaire_id', $anneeActive->id)->orWhereNull('annee_scolaire_id')
            ))
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($a) => $this->format($a));

        return response()->json(['success' => true, 'annonces' => $annonces]);
    }

    public function show($id)
    {
        $annonce = Annonce::findOrFail($id);
        return response()->json(['success' => true, 'annonce' => $this->format($annonce)]);
    }

    private function format(Annonce $a): array
    {
        return [
            'id'      => $a->id,
            'titre'   => $a->titre,
            'contenu' => $a->contenu,
            'type'    => $a->type,
            'classe'  => $a->classe->nom ?? "Toute l'école",
            'date'    => $a->created_at->format('d/m/Y H:i'),
        ];
    }
}
