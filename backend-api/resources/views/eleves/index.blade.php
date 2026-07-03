<x-app-layout>

    @if(session('error'))
        <div class="bg-red-100 text-red-600 p-4 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">👨‍🎓 Liste des élèves</h1>
        @if(auth()->user()->role !== 'enseignant')
        <a href="{{ route('eleves.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 text-sm font-medium">
            + Ajouter
        </a>
        @endif
    </div>

    {{-- FILTRES --}}
    <div class="bg-white p-4 rounded-xl shadow-sm mb-6">
        <form method="GET" action="{{ route('eleves.index') }}"
              class="flex flex-col sm:flex-row gap-3 sm:items-center flex-wrap">

            <div class="flex flex-col gap-1">
                <label class="text-xs text-gray-500 font-medium">Année scolaire</label>
                <select name="annee_id" class="border rounded-lg px-3 py-2 text-sm bg-white min-w-[160px]">
                    <option value="">-- Toutes les années --</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee->id }}"
                            {{ $annee_id == $annee->id ? 'selected' : '' }}>
                            {{ $annee->libelle }} {{ $annee->active ? '✅' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-xs text-gray-500 font-medium">Classe</label>
                <select name="classe_id" class="border rounded-lg px-3 py-2 text-sm bg-white min-w-[160px]">
                    <option value="">-- Toutes les classes --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ $classe_id == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="self-end bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 text-sm font-medium">
                🔍 Filtrer
            </button>

        </form>
    </div>

    <p class="text-sm text-gray-500 mb-3">
        {{ $eleves->count() }} élève(s) trouvé(s)
        @if($anneeActive && $annee_id == $anneeActive->id)
            pour l'année <strong>{{ $anneeActive->libelle }}</strong>
        @endif
    </p>

    <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
        <table class="w-full min-w-[750px]">
            <thead class="bg-gray-100 text-left text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Matricule</th>
                    <th class="p-4">Photo</th>
                    <th class="p-4">Nom</th>
                    <th class="p-4">Prénom</th>
                    <th class="p-4">Classe</th>
                    <th class="p-4">Année</th>
                    @if(auth()->user()->role !== 'enseignant')
                    <th class="p-4">Payé</th>
                    <th class="p-4">Reste</th>
                    <th class="p-4">Actions</th>
                    @endif
                </tr>
            </thead>

            <tbody class="text-sm">
                @forelse($eleves as $eleve)
                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4 text-gray-500">{{ $eleve->id }}</td>

                    <td class="p-4">
                        <span class="bg-gray-100 text-gray-700 text-xs font-mono font-medium px-2 py-1 rounded">
                            {{ $eleve->matricule }}
                        </span>
                    </td>

                    <td class="p-4">
                        @if($eleve->photo)
                            <img src="{{ asset('storage/' . $eleve->photo) }}"
                                 class="w-10 h-10 rounded-full object-cover border">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold text-xs">--</div>
                        @endif
                    </td>

                    <td class="p-4 font-medium text-gray-800">{{ $eleve->nom }}</td>
                    <td class="p-4 text-gray-700">{{ $eleve->prenom }}</td>

                    <td class="p-4">
                        <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2 py-1 rounded-full">
                            {{ $eleve->classe->nom ?? '—' }}
                        </span>
                    </td>

                    <td class="p-4 text-xs text-gray-500">
                        {{ $eleve->anneeScolaire->libelle ?? '—' }}
                    </td>

                    @if(auth()->user()->role !== 'enseignant')
                    <td class="p-4 text-green-600 font-medium">
                        {{ number_format($eleve->totalPaiements()) }} FCFA
                    </td>
                    <td class="p-4 font-medium {{ $eleve->resteAPayer() > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ number_format($eleve->resteAPayer()) }} FCFA
                    </td>
                    <td class="p-4">
                        <div class="flex gap-2 flex-wrap">
                            <a href="{{ route('eleves.edit', $eleve->id) }}"
                               class="bg-yellow-400 text-white px-3 py-1 rounded text-sm hover:bg-yellow-500">Modifier</a>
                            <form action="{{ route('eleves.destroy', $eleve->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cet élève ?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Supprimer</button>
                            </form>
                        </div>
                    </td>
                    @endif

                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center p-8 text-gray-400">
                        Aucun élève trouvé pour ces critères.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>
