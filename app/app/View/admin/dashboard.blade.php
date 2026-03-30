@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Tableau de Bord Administrateur</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-blue-500 text-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold">Total Apprenants</h3>
            <p class="text-4xl font-bold">{{ \App\Models\User::whereHas('role', fn($q) => $q->where('nom', 'apprenant'))->count() }}</p>
        </div>
        <div class="bg-green-500 text-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold">Formations Actives</h3>
            <p class="text-4xl font-bold">{{ \App\Models\Formation::count() }}</p>
        </div>
        <div class="bg-purple-500 text-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold">Sessions Ouvertes</h3>
            <p class="text-4xl font-bold">{{ \App\Models\Session::where('statut', 'ouverte')->count() }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Actions Rapides</h2>
        <div class="flex gap-4">
            <a href="{{ route('formations.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Nouvelle Formation</a>
            <a href="#" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">Gérer les Utilisateurs</a>
        </div>
    </div>
</div>
@endsection