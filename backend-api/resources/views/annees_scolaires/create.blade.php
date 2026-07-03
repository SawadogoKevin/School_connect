<x-app-layout>

    <div class="max-w-lg mx-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">🗓️ Nouvelle année scolaire</h1>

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

            <form method="POST" action="{{ route('annees.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 font-medium mb-1">
                        Libellé <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="libelle" value="{{ old('libelle') }}"
                           placeholder="ex: 2024-2025"
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                           required>
                    <p class="text-xs text-gray-400 mt-1">Format recommandé : 2024-2025</p>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">
                        Date de début <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_debut" value="{{ old('date_debut') }}"
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">
                        Date de fin <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date_fin" value="{{ old('date_fin') }}"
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
