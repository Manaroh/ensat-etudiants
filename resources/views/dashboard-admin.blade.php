<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Administrateur
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                <p>Bienvenue, Administrateur ENSAT.</p>

                <a href="{{ route('students.index') }}"
                   class="inline-block px-4 py-2 bg-black text-white rounded">
                    Gestion des étudiants (CRUD)
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
