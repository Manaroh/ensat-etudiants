<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Étudiant
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Mes infos -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold text-lg mb-4">Mes informations</h3>

                @if(!$student)
                    <p class="text-red-600">
                        Votre compte est créé, mais aucune fiche étudiant ENSAT n’est encore associée.
                        (L’administrateur doit associer votre compte.)
                    </p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><strong>N° Apogée :</strong> {{ $student->apogee }}</div>
                        <div><strong>Nom :</strong> {{ $student->nom }}</div>
                        <div><strong>Prénom :</strong> {{ $student->prenom }}</div>
                        <div><strong>Email :</strong> {{ $student->email }}</div>
                        <div><strong>Téléphone :</strong> {{ $student->telephone ?? '-' }}</div>

                        <div>
                            <strong>Photo :</strong><br>
                            @if($student->photo)
                                <img src="{{ asset('storage/'.$student->photo) }}"
                                     alt="photo"
                                     style="width:90px;height:90px;object-fit:cover;border-radius:10px;">
                            @else
                                -
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            
        </div>
    </div>
</x-app-layout>
