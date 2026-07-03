<x-app-layout>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">🗓️ Années scolaires</h1>
            @if($active)
                <p class="text-sm text-indigo-600 mt-1 font-medium">
                    ✅ Année active : <span class="font-bold">{{ $active->libelle }}</span>
                </p>
            @else
                <p class="text-sm text-red-500 mt-1 font-semibold">⚠️ Aucune année scolaire active</p>
            @endif
        </div>

        <a href="{{ route('annees.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-center font-medium">
            + Nouvelle année
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
        <table class="w-full min-w-[600px]">
            <thead class="bg-gray-100 text-left text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="p-4">Libellé</th>
                    <th class="p-4">Date début</th>
                    <th class="p-4">Date fin</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($annees as $annee)
                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4 font-semibold text-gray-800">{{ $annee->libelle }}</td>

                    <td class="p-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($annee->date_debut)->format('d/m/Y') }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($annee->date_fin)->format('d/m/Y') }}
                    </td>

                    <td class="p-4">
                        @if($annee->active)
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">
                                ✅ Active
                            </span>
                        @else
                            <span class="bg-gray-100 text-gray-500 text-xs font-medium px-3 py-1 rounded-full">
                                Inactive
                            </span>
                        @endif
                    </td>

                    <td class="p-4 flex flex-wrap gap-2 items-center">

                        @if(!$annee->active)
                        <form action="{{ route('annees.activer', $annee->id) }}" method="POST"
                              onsubmit="return confirm('Activer l\'année {{ $annee->libelle }} ? Cela désactivera l\'année actuelle.')">
                            @csrf
                            <button class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                                ▶ Activer
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('annees.edit', $annee->id) }}"
                           class="bg-yellow-400 text-white px-3 py-1 rounded text-sm hover:bg-yellow-500">
                            Modifier
                        </a>

                        @if(!$annee->active)
                        <form action="{{ route('annees.destroy', $annee->id) }}" method="POST"
                              onsubmit="return confirm('Supprimer cette année scolaire ?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                Supprimer
                            </button>
                        </form>
                        @endif

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-8 text-gray-400">
                        Aucune année scolaire enregistrée.
                        <a href="{{ route('annees.create') }}" class="text-indigo-600 underline">Créer la première</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>
