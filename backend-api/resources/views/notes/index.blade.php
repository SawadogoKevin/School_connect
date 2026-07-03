<x-app-layout>

    @if(session('error'))
        <div class="bg-red-100 text-red-600 p-4 rounded-lg mb-4">{{ session('error') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">📝 Notes</h1>
            @if(isset($anneeActive) && $anneeActive)
                <p class="text-sm text-indigo-600 mt-1">
                    Année scolaire : <strong>{{ $anneeActive->libelle }}</strong>
                </p>
            @endif
        </div>

        <div class="flex gap-3">
            <a href="{{ route('notes.create') }}"
               class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 font-medium text-sm">
                ➕ Saisir des notes
            </a>
            <a href="{{ route('bulletins.classe') }}"
               class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 font-medium text-sm">
                📋 Bulletins
            </a>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
        <table class="w-full min-w-[700px]">
            <thead class="bg-gray-100 text-left text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="p-4">Élève</th>
                    <th class="p-4">Matière</th>
                    <th class="p-4">Trimestre</th>
                    <th class="p-4 text-center">Note /20</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($notes as $note)
                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4 font-medium text-gray-800">
                        {{ $note->eleve->nom ?? '—' }} {{ $note->eleve->prenom ?? '' }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $note->matiere->nom ?? '—' }}
                    </td>

                    <td class="p-4">
                        <span class="bg-purple-50 text-purple-700 text-xs font-semibold px-2 py-1 rounded-full">
                            T{{ $note->trimestre }}
                        </span>
                    </td>

                    <td class="p-4 text-center">
                        <span class="text-lg font-bold {{ $note->note >= 10 ? 'text-green-600' : 'text-red-500' }}">
                            {{ $note->note }}
                        </span>
                    </td>

                    <td class="p-4">
                        <form action="{{ route('notes.destroy', $note->id) }}" method="POST"
                              onsubmit="return confirm('Supprimer cette note ?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                Supprimer
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-8 text-gray-400">
                        Aucune note enregistrée pour cette période.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <div class="bg-white rounded-xl shadow-sm p-5">
            
            <a href="{{ route('notes.edit', 0) }}"
               class="bg-yellow-400 text-white px-5 py-2 rounded-lg hover:bg-yellow-500 font-medium text-sm inline-block">
                ✏️ Modifier 
            </a>
        </div>
    </div>

</x-app-layout>
