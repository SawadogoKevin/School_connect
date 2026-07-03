<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absence;
use App\Models\Eleve;
use App\Models\Classe;
use App\Models\AnneeScolaire;

class AbsenceController extends Controller
{
    public function index(Request $request)
    {
        $classes  = Classe::all();
        $classeId = $request->classe_id;

        $query = Absence::with('eleve.classe')->orderByDesc('date_absence');

        if ($classeId) {
            $query->whereHas('eleve', fn($q) => $q->where('classe_id', $classeId));
        }

        $absences = $query->get();

        return view('absences.index', compact('absences', 'classes', 'classeId'));
    }

    public function create()
    {
        $classes = Classe::all();
        return view('absences.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'eleve_id'     => 'required|exists:eleves,id',
            'date_absence' => 'required|date',
            'motif'        => 'nullable|string|max:255',
            'justifiee'    => 'nullable|boolean',
        ]);

        $anneeActive = AnneeScolaire::active();

        Absence::create([
            'eleve_id'          => $request->eleve_id,
            'annee_scolaire_id' => $anneeActive?->id,
            'date_absence'      => $request->date_absence,
            'motif'             => $request->motif,
            'justifiee'         => $request->boolean('justifiee'),
        ]);

        return redirect()->route('absences.index')
            ->with('success', 'Absence enregistrée avec succès');
    }

    public function destroy($id)
    {
        Absence::findOrFail($id)->delete();
        return redirect()->route('absences.index')
            ->with('success', 'Absence supprimée');
    }
}
