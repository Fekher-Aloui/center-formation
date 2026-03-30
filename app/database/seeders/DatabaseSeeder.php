<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Formation;
use App\Models\Session;
use App\Models\Inscription;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Récupération des rôles (Assure-toi qu'ils existent en DB)
        $adminRole = Role::where('nom', 'administrateur')->first();
        $formateurRole = Role::where('nom', 'formateur')->first();
        $apprenantRole = Role::where('nom', 'apprenant')->first();

        // Vérification de sécurité si les rôles n'existent pas encore
        if (!$adminRole || !$formateurRole || !$apprenantRole) {
            $this->command->error("Certains rôles manquent dans la table 'roles'. Vérifie tes migrations !");
            return;
        }

        // 2. Users (Utilisation de updateOrCreate pour éviter l'erreur Duplicate Entry)
        $admin = User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'nom' => 'Admin',
                'prenom' => 'Principal',
                'password' => Hash::make('12345678'),
                'role_id' => $adminRole->id,
            ]
        );

        $formateur = User::updateOrCreate(
            ['email' => 'formateur@test.com'],
            [
                'nom' => 'Ali',
                'prenom' => 'Formateur',
                'password' => Hash::make('12345678'),
                'role_id' => $formateurRole->id,
            ]
        );

        $apprenant = User::updateOrCreate(
            ['email' => 'apprenant@test.com'],
            [
                'nom' => 'Sara',
                'prenom' => 'Apprenant',
                'password' => Hash::make('12345678'),
                'role_id' => $apprenantRole->id,
            ]
        );

        // 3. Formation (Recherche par titre pour éviter les doublons)
        $formation = Formation::updateOrCreate(
            ['titre' => 'Laravel Débutant'],
            [
                'description' => 'Apprendre Laravel بسهولة',
                'duree_totale' => 40,
                'niveau' => 'débutant',
                'tarif' => 300,
                // 'user_id' => $formateur->id, // Vérifie si ce champ existe dans ta migration formation
            ]
        );

        // 4. Session
        $session = Session::updateOrCreate(
            [
                'formation_id' => $formation->id,
                'date_debut' => '2026-01-10'
            ],
            [
                'date_fin' => '2026-02-10',
                'lieu' => 'Tunis',
                'horaire' => '09:00 - 12:00',
                'capacite_max' => 20,
                'statut' => 'ouverte',
                'formateur_id' => $formateur->id,
            ]
        );

        // 5. Inscription
        Inscription::updateOrCreate(
            [
                'apprenant_id' => $apprenant->id,
                'session_id' => $session->id
            ],
            [
                'date_inscription' => now(),
                'statut' => 'en attente',
                'mode_paiement' => 'cash',
            ]
        );

        $this->command->info("Seeding terminé avec succès !");
    }
}