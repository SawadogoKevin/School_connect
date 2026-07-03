<x-app-layout>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">🚫 Absences</h1>
        <a href="{{ route('absences.create') }}"
           class="bg-rose-500 text-white px-4 py-2 rounded-lg hover:bg-rose-600 font-medium text-sm text-center">
            + Signaler une absence
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white p-4 rounded-xl shadow-sm mb-6">
        <form method="GET" action="{{ route('absences.index') }}" class="flex gap-3 items-end">
            <div class="flex flex-col gap-1">
                <label class="text-xs text-gray-500 font-medium">Classe</label>
                <select name="classe_id" class="border rounded-lg px-3 py-2 text-sm bg-white min-w-[160px]">
                    <option value="">-- Toutes --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ $classeId == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 text-sm font-medium">
                🔍 Filtrer
            </button>
        </form>
    </div>

    <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
        <table class="w-full min-w-[700px]">
            <thead class="bg-gray-100 text-left text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="p-4">Élève</th>
                    <th class="p-4">Classe</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Motif</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($absences as $a)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-4 font-medium text-gray-800">{{ $a->eleve->nom }} {{ $a->eleve->prenom }}</td>
                    <td class="p-4 text-gray-600">{{ $a->eleve->classe->nom ?? '—' }}</td>
                    <td class="p-4 text-gray-600">{{ \Carbon\Carbon::parse($a->date_absence)->format('d/m/Y') }}</td>
                    <td class="p-4 text-gray-500">{{ $a->motif ?? '—' }}</td>
                    <td class="p-4">
                        @if($a->justifiee)
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">Justifiée</span>
                        @else
                            <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded-full">Non justifiée</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <form action="{{ route('absences.destroy', $a->id) }}" method="POST"
                              onsubmit="return confirm('Supprimer cette absence ?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center p-8 text-gray-400">Aucune absence enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>
