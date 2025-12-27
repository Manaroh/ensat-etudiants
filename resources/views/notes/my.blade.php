<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes notes
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if($notes->isEmpty())
                    <p>Aucune note disponible pour le moment.</p>
                @else
                    <table class="w-full border">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left p-2">Module</th>
                                <th class="text-left p-2">Note</th>
                                <th class="text-left p-2">Semestre</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($notes as $n)
                                <tr class="border-b">
                                    <td class="p-2">{{ $n->module }}</td>
                                    <td class="p-2">{{ $n->note }}</td>
                                    <td class="p-2">{{ $n->semestre ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
