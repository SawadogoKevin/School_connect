<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eleves', function (Blueprint $table) {
            $table->string('matricule')->nullable()->after('id');
        });

        // Génère un matricule unique pour les élèves déjà existants
        // Format : ELV-2026-0001
        $eleves = DB::table('eleves')->orderBy('id')->get();
        foreach ($eleves as $index => $eleve) {
            $matricule = 'ELV-' . date('Y') . '-' . str_pad($eleve->id, 4, '0', STR_PAD_LEFT);
            DB::table('eleves')->where('id', $eleve->id)->update(['matricule' => $matricule]);
        }

        Schema::table('eleves', function (Blueprint $table) {
            $table->string('matricule')->nullable(false)->unique()->change();
        });
    }

    public function down(): void
    {
        Schema::table('eleves', function (Blueprint $table) {
            $table->dropColumn('matricule');
        });
    }
};
