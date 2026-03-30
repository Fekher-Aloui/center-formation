@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Bienvenue, {{ Auth::user()->prenom }} !</h1>
    <p class="text-gray-600 mb-8">Voici un aperçu de votre apprentissage.</p>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4 border-b pb-2">Mes Formations</h2>
            <ul class="divide-y divide-gray-200">
                @forelse(Auth::user()->apprenant->inscriptions ?? [] as $inscription)
                    <li class="py-4 flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-indigo-600">{{ $inscription->session->formation->titre }}</p>
                            <p class="text-sm text-gray-500">Début : {{ $inscription->session->date_debut }}</p>
                        </div>
                        <span class="px-3 py-1 text-xs rounded-full {{ $inscription->statut == 'validée' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $inscription->statut }}
                        </span>
                    </li>
                @empty
                    <p class="text-gray-500 py-4">Vous n'êtes inscrit à aucune formation pour le moment.</p>
                @endforelse
            </ul>
        </div>

        <div class="bg-indigo-50 p-6 rounded-lg border border-indigo-100">
            <h2 class="text-xl font-bold text-indigo-900 mb-4">Découvrir</h2>
            <p class="mb-4 text-indigo-800">Prêt à apprendre quelque chose de nouveau ?</p>
            <a href="/formations" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition">
                Voir le catalogue
            </a>
        </div>
    </div>
</div>
@endsection