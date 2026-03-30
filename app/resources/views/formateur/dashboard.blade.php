<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Espace Formateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 text-center md:text-left">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-2xl font-bold text-indigo-700">Bienvenue, {{ Auth::user()->prenom }}</h3>
                <p class="text-gray-600">Vous avez {{ Auth::user()->formateur?->sessions?->count() ?? 0 }} sessions actives.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
                    <h4 class="font-bold border-b mb-4 pb-2">Mes Sessions de Formation</h4>
                    <ul class="divide-y">
                        @forelse(Auth::user()->formateur?->sessions ?? [] as $session)
                            <li class="py-3 flex justify-between items-center">
                                <div>
                                    <p class="font-semibold">{{ $session->formation->titre }}</p>
                                    <p class="text-xs text-gray-500">{{ $session->date_debut }} | {{ $session->lieu }}</p>
                                </div>
                                <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">
                                    {{ $session->inscriptions->count() }} inscrits
                                </span>
                            </li>
                        @empty
                            <p class="text-gray-400 py-4 italic">Aucune session assignée.</p>
                        @endforelse
                    </ul>
                </div>

                <div class="bg-indigo-900 text-white rounded-lg shadow p-6">
                    <h4 class="font-bold mb-4">Mon Profil</h4>
                    <p class="text-sm opacity-80 mb-2 font-medium">Spécialité :</p>
                    <p class="mb-4">{{ Auth::user()->formateur?->specialite ?? 'Non définie' }}</p>
                    <hr class="opacity-20 mb-4">
                    <button class="w-full bg-white text-indigo-900 py-2 rounded font-bold text-sm hover:bg-gray-100 transition">
                        Modifier ma Bio
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>