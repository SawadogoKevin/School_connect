<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Eleve extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'date_naissance',
        'photo',
        'classe_id',
        'annee_scolaire_id',
    ];

    // Relations
    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    // Relation N-N avec les comptes parents (application mobile)
    public function parents()
    {
        return $this->belongsToMany(ParentUser::class, 'parent_eleve', 'eleve_id', 'parent_id')
                    ->withPivot('lien')
                    ->withTimestamps();
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    // Soft delete cascade
    protected static function booted()
    {
        static::deleting(function ($eleve) {
            if ($eleve->isForceDeleting()) {
                $eleve->notes()->forceDelete();
            } else {
                $eleve->notes()->delete();
            }
        });
    }

    // Calcul du total payé par l'élève
    public function totalPaiements()
    {
        return $this->paiements->sum('montant');
    }

    // Calcul du reste à payer
    public function resteAPayer()
    {
        return $this->classe->frais_scolarite - $this->totalPaiements();
    }

    // Calcul moyenne pondérée par trimestre
    public function moyenne($trimestre)
    {
        $notes = $this->notes()
                      ->where('trimestre', $trimestre)
                      ->with('matiere')
                      ->get();

        $matieres = \App\Models\Matiere::where('classe_id', $this->classe_id)->get();

        foreach ($matieres as $matiere) {
            $noteExiste = $notes->where('matiere_id', $matiere->id)->first();
            if (!$noteExiste) {
                return null;
            }
        }

        $total = 0;
        $coefTotal = 0;

        foreach ($notes as $note) {
            $coef = $note->matiere->coefficient ?? 0;
            $total += $note->note * $coef;
            $coefTotal += $coef;
        }

        $moyenne = $coefTotal > 0 ? ($total / $coefTotal) : 0;

        return round($moyenne / 2, 2);
    }

    // Calcul du rang de l'élève dans sa classe, pour un trimestre donné
    public function rang($trimestre)
    {
        $eleves = self::where('classe_id', $this->classe_id)
                       ->where('annee_scolaire_id', $this->annee_scolaire_id)
                       ->get();

        $classement = $eleves->map(function ($e) use ($trimestre) {
            return ['id' => $e->id, 'moyenne' => $e->moyenne($trimestre) ?? 0];
        })->sortByDesc('moyenne')->values();

        foreach ($classement as $index => $c) {
            if ($c['id'] == $this->id) {
                return [
                    'rang'         => $index + 1,
                    'total_eleves' => $classement->count(),
                ];
            }
        }

        return ['rang' => null, 'total_eleves' => $classement->count()];
    }
}
