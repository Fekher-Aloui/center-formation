<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mon Espace Apprenant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4 flex items-center">
                        <span class="mr-2">🎓</span> Mes Formations
                    </h3>
                    <div class="space-y-4">
                        @forelse(Auth::user()->apprenant?->inscriptions ?? [] as $inscription)
                            <div class="border-l-4 border-green-500 bg-gray-50 p-4 rounded">
                                <p class="font-bold">{{ $inscription->session->formation->titre }}</p>
                                <p class="text-sm text-gray-500">Statut : {{ $inscription->statut }}</p>
                            </div>
                        @empty
                            <p class="text-gray-400 italic">Vous n'êtes inscrit à aucune formation.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow border border-indigo-100">
                    <h3 class="text-lg font-bold mb-4">Découvrir de nouvelles formations</h3>
                    <p class="text-gray-600 mb-6 text-sm italic">Élargissez vos compétences en consultant notre catalogue complet.</p>
                    <a href="{{ route('course') }}" class="block text-center bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 transition">
                        Parcourir le Catalogue
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>