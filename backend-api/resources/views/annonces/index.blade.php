<x-app-layout>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📢 Annonces & Notifications</h1>
        <a href="{{ route('annonces.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 font-medium text-sm text-center">
            + Publier une annonce
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($annonces as $annonce)
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex justify-between items-start gap-3">
                <div>
                    @php
                        $badges = [
                            'info'      => 'bg-blue-100 text-blue-700',
                            'important' => 'bg-red-100 text-red-700',
                            'paiement'  => 'bg-amber-100 text-amber-700',
                            'examen'    => 'bg-purple-100 text-purple-700',
                            'reunion'   => 'bg-emerald-100 text-emerald-700',
                        ];
                    @endphp
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $badges[$annonce->type] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($annonce->type) }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $annonce->classe->nom ?? "Toute l'école" }}</span>
                    </div>
                    <h2 class="font-semibold text-gray-800 text-lg">{{ $annonce->titre }}</h2>
                </div>
                <form action="{{ route('annonces.destroy', $annonce->id) }}" method="POST"
                      onsubmit="return confirm('Supprimer cette annonce ?')">
                    @csrf @method('DELETE')
                    <button class="text-red-500 hover:text-red-700 text-sm">🗑</button>
                </form>
            </div>
            <p class="text-gray-600 mt-2 text-sm">{{ $annonce->contenu }}</p>
            <p class="text-xs text-gray-400 mt-3">{{ $annonce->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-400">
            Aucune annonce publiée pour le moment.
        </div>
        @endforelse
    </div>

</x-app-layout>
