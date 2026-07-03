<x-app-layout>

    <div class="max-w-lg mx-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">🚫 Signaler une absence</h1>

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

            <form method="POST" action="{{ route('absences.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Classe</label>
                    <select id="classe_select" class="w-full border rounded-lg px-3 py-2 mb-3 focus:ring-2 focus:ring-indigo-400 outline-none">
                        <option value="">-- Choisir une classe --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                        @endforeach
                    </select>

                    <label class="block text-gray-700 font-medium mb-1">Élève <span class="text-red-500">*</span></label>
                    <select name="eleve_id" id="eleve_select" required
                            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                        <option value="">-- Choisir d'abord une classe --</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="date_absence" required
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Motif (optionnel)</label>
                    <input type="text" name="motif" placeholder="ex: Maladie, rendez-vous médical..."
                           class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="justifiee" id="justifiee" value="1" class="rounded">
                    <label for="justifiee" class="text-gray-700">Absence justifiée</label>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('absences.index') }}"
                       class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-600">↩ Annuler</a>
                    <button type="submit"
                            class="bg-rose-500 text-white px-6 py-2 rounded-lg hover:bg-rose-600 font-medium">
                        💾 Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('classe_select').addEventListener('change', function () {
            const classeId = this.value;
            const eleveSelect = document.getElementById('eleve_select');
            eleveSelect.innerHTML = '<option value="">Chargement...</option>';
            if (!classeId) {
                eleveSelect.innerHTML = "<option value=''>-- Choisir d'abord une classe --</option>";
                return;
            }
            fetch(`/get-eleves/${classeId}`)
                .then(res => res.json())
                .then(data => {
                    eleveSelect.innerHTML = "<option value=''>-- Choisir un élève --</option>";
                    data.forEach(eleve => {
                        const opt = document.createElement('option');
                        opt.value = eleve.id;
                        opt.textContent = `${eleve.nom} ${eleve.prenom}`;
                        eleveSelect.appendChild(opt);
                    });
                });
        });
    </script>

</x-app-layout>
