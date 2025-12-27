<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier l’étudiant
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-100 border border-red-200 rounded">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="block mb-1">N° Apogée</label>
                        <input name="apogee" class="w-full border p-2 rounded"
                               value="{{ old('apogee', $student->apogee) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1">Nom</label>
                        <input name="nom" class="w-full border p-2 rounded"
                               value="{{ old('nom', $student->nom) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1">Prénom</label>
                        <input name="prenom" class="w-full border p-2 rounded"
                               value="{{ old('prenom', $student->prenom) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1">Email</label>
                        <input type="email" name="email" class="w-full border p-2 rounded"
                               value="{{ old('email', $student->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1">Téléphone</label>
                        <input name="telephone" class="w-full border p-2 rounded"
                               value="{{ old('telephone', $student->telephone) }}">
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1">Photo (optionnel)</label>
                        <input type="file" name="photo" class="w-full border p-2 rounded">
                    </div>

                    @if($student->photo)
                        <div class="mb-4">
                            <p class="mb-2">Photo actuelle :</p>
                            <img src="{{ asset('storage/'.$student->photo) }}"
                                 alt="photo"
                                 style="width:80px; height:80px; object-fit:cover; border-radius:10px;">
                        </div>
                    @endif

                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-black text-white rounded" type="submit">
                            Mettre à jour
                        </button>
                        <a class="px-4 py-2 border rounded" href="{{ route('students.index') }}">
                            Retour
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
