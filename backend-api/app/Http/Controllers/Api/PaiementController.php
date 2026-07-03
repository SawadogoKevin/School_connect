<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index(Request $request, $eleveId)
    {
        $eleve = $request->user()->eleves()->where('eleves.id', $eleveId)->with('classe')->first();

        if (!$eleve) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        $paiements = $eleve->paiements()->orderByDesc('date_paiement')->get()
            ->map(fn($p) => [
                'id'            => $p->id,
                'montant'       => $p->montant,
                'date_paiement' => $p->date_paiement,
            ]);

        return response()->json([
            'success'         => true,
            'paiements'       => $paiements,
            'frais_scolarite' => $eleve->classe->frais_scolarite ?? 0,
            'total_paye'      => $eleve->totalPaiements(),
            'reste_a_payer'   => $eleve->resteAPayer(),
        ]);
    }

    public function recu(Request $request, $eleveId, $paiementId)
    {
        $eleve = $request->user()->eleves()->where('eleves.id', $eleveId)->with('classe')->first();

        if (!$eleve) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        $paiement = Paiement::where('eleve_id', $eleve->id)->where('id', $paiementId)
                             ->with('eleve.classe')->first();

        if (!$paiement) {
            return response()->json(['success' => false, 'message' => 'Paiement introuvable'], 404);
        }

        $reste = $eleve->resteAPayer();
        $pdf   = Pdf::loadView('paiements.recu', compact('paiement', 'reste'));

        return $pdf->download('recu_paiement_' . $paiement->id . '.pdf');
    }
}
