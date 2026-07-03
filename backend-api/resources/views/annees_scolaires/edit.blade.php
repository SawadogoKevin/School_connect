<x-app-layout>

    <div class="max-w-lg mx-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Modifier l'année scolaire</h1>

        <div class="bg-white rounded-xl shadow-sm p-6">

            @if($errors->any())
                <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('annees.update', $annee->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700 font-medium mb-1">
                        Libellé <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="libelle"
                           value="{{ old('libelle', $annee->libelle) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">
                        Date de début <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_debut"
                           value="{{ old('date_debut', $annee->date_debut->format('Y-m-d')) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">
                        Date de fin <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_fin"
                           value="{{ old('date_fin', $annee->date_fin->format('Y-m-d')) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                           required>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('annees.index') }}"
                       class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600">
                        ↩ Annuler
                    </a>
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 font-medium">
                        💾 Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>

</x-app-layout>
