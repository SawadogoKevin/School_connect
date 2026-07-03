<x-app-layout>

<div class="max-w-2xl mx-auto">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">➕ Ajouter un élève</h2>

    @if($anneeActive)
        <div class="bg-indigo-50 border border-indigo-200 rounded-lg px-4 py-3 mb-5 flex items-center gap-3">
            <span class="text-2xl">📅</span>
            <div>
                <p class="text-indigo-700 font-semibold text-sm">Inscription pour l'année scolaire</p>
                <p class="text-indigo-900 font-bold">{{ $anneeActive->libelle }}</p>
            </div>
        </div>
    @else
        <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3 mb-5">
            <p class="text-red-700 font-semibold text-sm">⚠️ Aucune année scolaire active. Impossible d'inscrire un élève.</p>
        </div>
    @endif

    @if(!$anneeActive)
        <a href="{{ route('annees.index') }}" class="inline-block bg-indigo-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-indigo-700">
            → Gérer les années scolaires
        </a>
    @else

    <div class="bg-white p-6 rounded-xl shadow-sm">

        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('eleves.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Nom <span class="text-red-500">*</span></label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Prénom <span class="text-red-500">*</span></label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}" required
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Date de naissance <span class="text-red-500">*</span></label>
                <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Classe <span class="text-red-500">*</span></label>
                <select name="classe_id" required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                    <option value="">-- Choisir une classe --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }} ({{ number_format($classe->frais_scolarite) }} FCFA)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Photo <span class="text-red-500">*</span></label>
                <input type="file" name="photo" accept="image/*" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none bg-white">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('eleves.index') }}"
                   class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">↩ Annuler</a>
                <button type="submit"
                        class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 font-medium">
                    💾 Enregistrer
                </button>
            </div>

        </form>
    </div>

    @endif

</div>

</x-app-layout>
