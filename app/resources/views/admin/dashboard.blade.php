<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight italic">
            {{ __('Tableau de Bord - Administration') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 text-center">
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-blue-600">
                    <p class="text-gray-500 font-medium uppercase text-xs">Utilisateurs</p>
                    <p class="text-3xl font-bold">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-green-600">
                    <p class="text-gray-500 font-medium uppercase text-xs">Formations</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Formation::count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-purple-600">
                    <p class="text-gray-500 font-medium uppercase text-xs">Sessions</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Session::count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-red-600">
                    <p class="text-gray-500 font-medium uppercase text-xs">Inscriptions</p>
                    <p class="text-3xl font-bold">{{ \App\Models\Inscription::count() }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Gestion du Système</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="#" class="flex items-center p-4 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <span class="bg-blue-600 text-white p-2 rounded mr-3">👥</span>
                        <span>Gérer les comptes utilisateurs</span>
                    </a>
                    <a href="#" class="flex items-center p-4 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <span class="bg-green-600 text-white p-2 rounded mr-3">📚</span>
                        <span>Valider les nouvelles formations</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>