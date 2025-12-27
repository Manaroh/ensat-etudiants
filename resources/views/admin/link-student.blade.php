<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Associer un compte étudiant
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg">

                <p class="mb-4 text-gray-600">
                    Sélectionner un compte étudiant inscrit afin de créer sa fiche ENSAT.
                </p>

                @if($users->isEmpty())
                    <div class="p-4 bg-green-100 border border-green-200 rounded">
                        Tous les étudiants sont déjà associés 🎉
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.link-student.store') }}">
                        @csrf

                        <!-- Sélection user -->
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Compte étudiant (email)</label>
                            <select name="user_id" class="w-full border rounded p-2" required>
                                <option value="">-- Choisir un compte --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }} — {{ $user->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Apogée -->
                        <div class="mb-4">
                            <label class="block font-medium mb-1">N° Apogée</label>
                            <input name="apogee" class="w-full border p-2 rounded" required>
                        </div>

                        <!-- Nom -->
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Nom</label>
                            <input name="nom" class="w-full border p-2 rounded" required>
                        </div>

                        <!-- Prénom -->
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Prénom</label>
                            <input name="prenom" class="w-full border p-2 rounded" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Email</label>
                            <input name="email" type="email" class="w-full border p-2 rounded" required>
                        </div>

                        <!-- Téléphone -->
                        <div class="mb-6">
                            <label class="block font-medium mb-1">Téléphone</label>
                            <input name="telephone" class="w-full border p-2 rounded">
                        </div>

                        <button type="submit"
                                class="px-6 py-2 bg-black text-white rounded">
                            Associer l’étudiant
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
