<x-app-layout>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">💳 Paiements</h1>
            @if($anneeActive)
                <p class="text-sm text-indigo-600 mt-1">
                    Année scolaire : <strong>{{ $anneeActive->libelle }}</strong>
                </p>
            @endif
        </div>

        <a href="{{ route('paiements.create') }}"
           class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 font-medium text-sm text-center">
            ➕ Nouveau paiement
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
        <table class="w-full min-w-[700px]">
            <thead class="bg-gray-100 text-left text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="p-4">Élève</th>
                    <th class="p-4">Classe</th>
                    <th class="p-4">Année</th>
                    <th class="p-4">Montant</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Reçu</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($paiements as $p)
                <tr class="border-t hover:bg-gray-50 transition">

                    <td class="p-4 font-medium text-gray-800">
                        {{ $p->eleve->nom ?? '—' }} {{ $p->eleve->prenom ?? '' }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $p->eleve->classe->nom ?? '—' }}
                    </td>

                    <td class="p-4 text-xs text-gray-500">
                        {{ $p->anneeScolaire->libelle ?? '—' }}
                    </td>

                    <td class="p-4 font-bold text-green-600">
                        {{ number_format($p->montant) }} FCFA
                    </td>

                    <td class="p-4 text-gray-500">
                        {{ \Carbon\Carbon::parse($p->date_paiement)->format('d/m/Y') }}
                    </td>

                    <td class="p-4">
                        <a href="{{ route('paiements.recu', $p->id) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                            📄 Reçu
                        </a>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-8 text-gray-400">
                        Aucun paiement enregistré pour cette année.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($paiements->count() > 0)
    <div class="mt-4 flex justify-end">
        <div class="bg-white rounded-xl shadow-sm px-6 py-4 text-right">
            <p class="text-sm text-gray-500">Total des paiements</p>
            <p class="text-2xl font-bold text-green-600">
                {{ number_format($paiements->sum('montant')) }} FCFA
            </p>
        </div>
    </div>
    @endif

</x-app-layout>
