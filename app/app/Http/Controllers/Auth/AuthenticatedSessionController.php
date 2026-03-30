<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affiche la vue de connexion.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Gère une demande d'authentification entrante.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Authentifier l'utilisateur
        $request->authenticate();

        // 2. Régénérer la session pour éviter les fixations de session
        $request->session()->regenerate();

        // 3. Récupérer l'utilisateur connecté
        $user = Auth::user();

        // 4. Redirection basée sur le nom du rôle (Slug)
        // Note : Assure-toi que la relation 'role' existe dans ton modèle User
        if ($user->role && $user->role->nom === 'administrateur') {
            return redirect()->intended(route('admin.dashboard'));
        } 
        
        if ($user->role && $user->role->nom === 'formateur') {
            return redirect()->intended(route('formateur.dashboard'));
        }

        if ($user->role && $user->role->nom === 'apprenant') {
            return redirect()->intended(route('apprenant.dashboard'));
        }

        // Redirection par défaut (ex: accueil ou dashboard générique)
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Détruit une session authentifiée (Déconnexion).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}