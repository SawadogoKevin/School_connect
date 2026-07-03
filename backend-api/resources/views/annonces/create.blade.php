<x-app-layout>

    <div class="max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">📢 Nouvelle annonce</h1>

        <div class="bg-white rounded-xl shadow-sm p-6">

            @if($errors->any())
                <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('annonces.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Titre <span class="text-red-500">*</span></label>
                    <input type="text" name="titre" value="{{ old('titre') }}" required
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Contenu <span class="text-red-500">*</span></label>
                    <textarea name="contenu" rows="5" required
                              class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">{{ old('contenu') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Type <span class="text-red-500">*</span></label>
                        <select name="type" required class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                            <option value="info">Information</option>
                            <option value="important">Important</option>
                            <option value="paiement">Paiement</option>
                            <option value="examen">Examen</option>
                            <option value="reunion">Réunion</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Classe ciblée</label>
                        <select name="classe_id" class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                            <option value="">-- Toute l'école --</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('annonces.index') }}"
                       class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600">↩ Annuler</a>
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 font-medium">
                        📢 Publier
                    </button>
                </div>

            </form>
        </div>
    </div>

</x-app-layout>
