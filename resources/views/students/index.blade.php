<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des étudiants
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 border border-green-200 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-4">
                    <a href="{{ route('students.create') }}"
                       class="px-4 py-2 bg-black text-white rounded">
                        + Ajouter un étudiant
                    </a>
                </div>

                <table class="w-full border">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left p-2">N° Apogée</th>
                            <th class="text-left p-2">Nom</th>
                            <th class="text-left p-2">Prénom</th>
                            <th class="text-left p-2">Email</th>
                            <th class="text-left p-2">Téléphone</th>
                            <th class="text-left p-2">Photo</th>
                            <th class="text-left p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $s)
                            <tr class="border-b">
                                <td class="p-2">{{ $s->apogee }}</td>
                                <td class="p-2">{{ $s->nom ?: '(à compléter)' }}</td>                                <td class="p-2">{{ $s->prenom }}</td>
                                <td class="p-2">{{ $s->email }}</td>
                                <td class="p-2">{{ $s->telephone ?? '-' }}</td>
                                <td class="p-2">
                                    @if($s->photo)
                                        <img src="{{ asset('storage/'.$s->photo) }}"
                                             alt="photo"
                                             style="width:50px; height:50px; object-fit:cover; border-radius:8px;">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="p-2 flex gap-2">
                                    <a class="px-3 py-1 border rounded"
                                       href="{{ route('students.edit', $s) }}">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('students.destroy', $s) }}"
                                          onsubmit="return confirm('Supprimer cet étudiant ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 bg-red-600 text-white rounded" type="submit">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-4 text-center">Aucun étudiant.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $students->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
