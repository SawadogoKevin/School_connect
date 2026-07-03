<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParentUser;
use App\Models\Eleve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nom'                  => 'required|string|max:255',
            'prenom'               => 'required|string|max:255',
            'email'                => 'required|email|unique:parents,email',
            'telephone'            => 'nullable|string|max:30',
            'password'             => 'required|string|min:6|confirmed',
            'matricule'            => 'required|string',
        ]);

        $eleve = Eleve::where('matricule', $request->matricule)->first();

        if (!$eleve) {
            throw ValidationException::withMessages([
                'matricule' => ['Aucun élève ne correspond à ce matricule.'],
            ]);
        }

        $parent = ParentUser::create([
            'nom'       => $request->nom,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'password'  => Hash::make($request->password),
        ]);

        $parent->eleves()->attach($eleve->id, ['lien' => 'parent']);

        $token = $parent->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Compte créé avec succès',
            'token'   => $token,
            'parent'  => [
                'id'        => $parent->id,
                'nom'       => $parent->nom,
                'prenom'    => $parent->prenom,
                'email'     => $parent->email,
                'telephone' => $parent->telephone,
                'photo'     => null,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $parent = ParentUser::where('email', $request->email)->first();

        if (!$parent || !Hash::check($request->password, $parent->password)) {
            throw ValidationException::withMessages([
                'email' => ['Identifiants incorrects.'],
            ]);
        }

        $parent->tokens()->where('name', 'auth-token')->delete();
        $token = $parent->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'token'   => $token,
            'parent'  => [
                'id'        => $parent->id,
                'nom'       => $parent->nom,
                'prenom'    => $parent->prenom,
                'email'     => $parent->email,
                'telephone' => $parent->telephone,
                'photo'     => $parent->photo ? asset('storage/' . $parent->photo) : null,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true, 'message' => 'Déconnexion réussie']);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'      => 'required|string|min:6|confirmed',
        ]);

        $parent = $request->user();

        if (!Hash::check($request->current_password, $parent->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Le mot de passe actuel est incorrect.'],
            ]);
        }

        $parent->update(['password' => Hash::make($request->new_password)]);

        return response()->json(['success' => true, 'message' => 'Mot de passe modifié avec succès']);
    }

    public function me(Request $request)
    {
        $parent = $request->user();

        return response()->json([
            'success' => true,
            'parent'  => [
                'id'        => $parent->id,
                'nom'       => $parent->nom,
                'prenom'    => $parent->prenom,
                'email'     => $parent->email,
                'telephone' => $parent->telephone,
                'photo'     => $parent->photo ? asset('storage/' . $parent->photo) : null,
            ],
        ]);
    }
}
