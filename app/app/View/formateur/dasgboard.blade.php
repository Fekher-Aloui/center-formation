@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Espace Formateur</h1>
        <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
            Connecté en tant que : {{ Auth::user()->prenom }} {{ Auth::user()->nom }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white border-l-4 border-indigo-500 p-6 rounded-lg shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Mes Sessions Actives</h3>
            <p class="text-3xl font-bold text-gray-900">
                {{ Auth::user()->formateur->sessions->where('statut', 'ouverte')->count() ?? 0 }}
            </p>
        </div>
        <div class="bg-white border-l-4 border-green-500 p-6 rounded-lg shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium uppercase">Total Apprenants à charge</h3>
            <p class="text-3xl font-bold text-gray-900">
                @php
                    $totalApprenants = Auth::user()->formateur->sessions->sum(function($session) {
                        return $session->inscriptions->count();
                    });
                @endphp
                {{ $totalApprenants }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-lg font-bold text-gray-800">Mon Planning de Formations</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Formation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Période</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lieu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Apprenants</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse(Auth::user()->formateur->sessions as $session)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-indigo-600">
                        {{ $session->