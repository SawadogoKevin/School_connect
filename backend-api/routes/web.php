<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnneeScolaireController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

use App\Models\Eleve;
use App\Models\Classe;
use App\Models\Note;
use App\Models\Matiere;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| 1. ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('welcome'));

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        return redirect('/dashboard');
    }
    return back()->withErrors(['email' => 'Identifiants incorrects']);
});

Route::get('/login', fn() => view('auth.login'))->name('login');

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/welcome', fn() => view('welcome'))->name('welcome');

/*
|--------------------------------------------------------------------------
| 2. DÉCONNEXION
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| 3. ROUTES AUTHENTIFIÉES (tous rôles)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('eleves', EleveController::class);

    // AJAX
    Route::get('/get-matieres/{classe_id}', fn($id) => response()->json(Matiere::where('classe_id', $id)->get()));
    Route::get('/get-eleves/{classe_id}',   fn($id) => response()->json(Eleve::where('classe_id', $id)->get()));
    Route::get('/eleve/{id}/reste', function ($id) {
        $eleve = Eleve::find($id);
        return $eleve ? $eleve->resteAPayer() : 0;
    });
});

/*
|--------------------------------------------------------------------------
| 4. ROUTES GESTIONNAIRE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:gestionnaire'])->group(function () {

    Route::resource('classes',   ClasseController::class);
    Route::resource('paiements', PaiementController::class);

    Route::get('/paiements/{id}/recu', [PaiementController::class, 'recu'])->name('paiements.recu');

    // ── ANNÉES SCOLAIRES ──
    Route::resource('annees', AnneeScolaireController::class)->except(['show']);
    Route::post('/annees/{id}/activer', [AnneeScolaireController::class, 'activer'])->name('annees.activer');

    // ── ANNONCES ──
    Route::resource('annonces', AnnonceController::class)->except(['show', 'edit', 'update']);

    // ── ABSENCES ──
    Route::resource('absences', AbsenceController::class)->except(['show', 'edit', 'update']);
});

/*
|--------------------------------------------------------------------------
| 5. ROUTES ENSEIGNANT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:enseignant'])->group(function () {

    Route::get('/notes/saisie',  [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes/saisie', [NoteController::class, 'storeForm'])->name('notes.storeForm');
    Route::post('/notes/save',   [NoteController::class, 'store'])->name('notes.store');

    Route::put('/notes/update-grouped', [NoteController::class, 'updateGrouped'])->name('notes.updateGrouped');

    Route::resource('notes', NoteController::class);

    Route::get('/notes/releve/{classe}', [NoteController::class, 'releve'])->name('notes.releve');

    Route::get('/bulletin/{id}',     [NoteController::class, 'bulletin'])->name('notes.bulletin');
    Route::get('/bulletin/{id}/pdf', [NoteController::class, 'bulletinPDF'])->name('notes.bulletin.pdf');

    Route::get('/get-notes-existantes/{classe}/{matiere}/{trimestre}',
        [NoteController::class, 'getNotesExistantes']);
});

/*
|--------------------------------------------------------------------------
| 6. BULLETINS (enseignant + gestionnaire)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/bulletins',                  [NoteController::class, 'choisirClasse'])->name('bulletins.classe');
    Route::get('/bulletins/classe/{id}',      [NoteController::class, 'bulletinsParClasse'])->name('bulletins.par.classe');
    Route::get('/bulletins/classe/{id}/pdf',  [NoteController::class, 'bulletinsClassePDF'])->name('bulletins.classe.pdf');
});

/*
|--------------------------------------------------------------------------
| 7. AFFECTATIONS
|--------------------------------------------------------------------------
*/
Route::get('/affectations',             [AffectationController::class, 'index'])->name('affectations.index');
Route::get('/affectations/{id}/create', [AffectationController::class, 'create'])->name('affectations.create');
Route::post('/affectations/{id}',       [AffectationController::class, 'store'])->name('affectations.store');
Route::delete('/affectations/{id}',     [AffectationController::class, 'destroy'])->name('affectations.destroy');

/*
|--------------------------------------------------------------------------
| 8. MOT DE PASSE OUBLIÉ
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password',   [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password',  [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password',   [ResetPasswordController::class, 'reset'])->name('password.update');
