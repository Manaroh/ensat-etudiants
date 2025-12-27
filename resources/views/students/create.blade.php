<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajouter un étudiant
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

                <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label>N° Apogée</label>
                        <input name="apogee" class="w-full border p-2 rounded" value="{{ old('apogee') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Nom</label>
                        <input name="nom" class="w-full border p-2 rounded" value="{{ old('nom') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Prénom</label>
                        <input name="prenom" class="w-full border p-2 rounded" value="{{ old('prenom') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="w-full border p-2 rounded" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Téléphone</label>
                        <input name="telephone" class="w-full border p-2 rounded" value="{{ old('telephone') }}">
                    </div>

                    <div class="mb-4">
                        <label>Photo</label>
                        <input type="file" name="photo" class="w-full border p-2 rounded">
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-black text-white rounded" type="submit">
                            Enregistrer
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
