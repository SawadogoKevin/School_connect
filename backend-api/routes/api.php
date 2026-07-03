<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EleveController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\AbsenceController;
use App\Http\Controllers\Api\AnnonceController;

// Routes publiques
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Routes protégées (parent connecté via Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::get('/me',               [AuthController::class, 'me']);

    // Enfants
    Route::get('/mes-enfants',              [EleveController::class, 'mesEnfants']);
    Route::post('/mes-enfants/ajouter',     [EleveController::class, 'ajouterEnfant']);
    Route::get('/eleves/{eleve}/dashboard', [EleveController::class, 'dashboard']);

    // Notes
    Route::get('/eleves/{eleve}/notes',          [NoteController::class, 'index']);
    Route::get('/eleves/{eleve}/notes/moyennes', [NoteController::class, 'moyennesAnnuelles']);

    // Paiements
    Route::get('/eleves/{eleve}/paiements',                 [PaiementController::class, 'index']);
    Route::get('/eleves/{eleve}/paiements/{paiement}/recu', [PaiementController::class, 'recu']);

    // Absences
    Route::get('/eleves/{eleve}/absences', [AbsenceController::class, 'index']);

    // Annonces
    Route::get('/annonces',      [AnnonceController::class, 'index']);
    Route::get('/annonces/{id}', [AnnonceController::class, 'show']);
});
