<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Eleve;
use App\Models\AnneeScolaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PaiementController extends Controller
{
    public function index()
    {
        $anneeActive = AnneeScolaire::active();
        $annees      = AnneeScolaire::orderByDesc('date_debut')->get();

        $query = Paiement::with('eleve', 'anneeScolaire');

        if ($anneeActive) {
            $query->where('annee_scolaire_id', $anneeActive->id);
        }

        $paiements = $query->get();

        return view('paiements.index', compact('paiements', 'anneeActive', 'annees'));
    }

    public function create()
    {
        $classes     = \App\Models\Classe::all();
        $anneeActive = AnneeScolaire::active();

        return view('paiements.create', compact('classes', 'anneeActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required',
            'montant'  => 'required|numeric|min:0',
        ]);

        $anneeActive = AnneeScolaire::active();

        if (!$anneeActive) {
            return back()->with('error', 'Aucune année scolaire active.');
        }

        $eleve = Eleve::findOrFail($request->eleve_id);
        $reste = $eleve->resteAPayer();

        if ($request->montant > $reste) {
            return back()->withErrors([
                'error' => 'La somme saisie est supérieure au reste à payer'
            ])->withInput();
        }

        Paiement::create([
            'eleve_id'          => $eleve->id,
            'montant'           => $request->montant,
            'date_paiement'     => Carbon::now(),
            'annee_scolaire_id' => $anneeActive->id,
        ]);

        return redirect()->route('paiements.index')
            ->with('success', 'Paiement enregistré avec succès');
    }

    public function recu($id)
    {
        $paiement = Paiement::with('eleve.classe', 'anneeScolaire')->findOrFail($id);
        $reste    = $paiement->eleve->resteAPayer();

        $pdf = Pdf::loadView('paiements.recu', compact('paiement', 'reste'));

        return $pdf->download('recu_paiement.pdf');
    }
}
