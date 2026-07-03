<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index(Request $request, $eleveId)
    {
        $eleve = $request->user()->eleves()->where('eleves.id', $eleveId)->first();

        if (!$eleve) {
            return response()->json(['success' => false, 'message' => 'Non autorisé'], 403);
        }

        $absences = $eleve->absences()->orderByDesc('date_absence')->get()
            ->map(fn($a) => [
                'id'           => $a->id,
                'date_absence' => $a->date_absence->format('Y-m-d'),
                'motif'        => $a->motif,
                'justifiee'    => $a->justifiee,
            ]);

        return response()->json([
            'success'        => true,
            'absences'       => $absences,
            'total_absences' => $absences->count(),
        ]);
    }
}
