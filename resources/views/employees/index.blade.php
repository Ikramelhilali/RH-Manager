<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestion des Employés</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 rounded-lg shadow">
        <a href="{{ route('employees.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Ajouter un Employé</a>
        <table class="w-full mt-4 border">
            <thead><tr class="bg-gray-100">
                <th class="border p-2">Photo</th><th class="border p-2">Nom</th><th class="border p-2">Fonction</th><th class="border p-2">Département</th><th class="border p-2">Actions</th>
            </tr></thead>
            <tbody>
                @foreach($employees as $e)
                <tr>
                    <td class="border p-2">
                        @if($e->photo) <img src="{{ asset('storage/' . $e->photo) }}" width="40" class="rounded-full"> @endif
                    </td>
                    <td class="border p-2">{{ $e->prenom }} {{ $e->nom }}</td>
                    <td class="border p-2">{{ $e->fonction }}</td>
                    <td class="border p-2">{{ $e->department->nom }}</td>
                    <td class="border p-2">
                        <form action="{{ route('employees.destroy', $e->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600">Supprimer</button>
                        </form>
                    </td>
                    <td class="border p-2">
    <a href="{{ route('employees.edit', $e->id) }}" class="text-yellow-600 mr-3 inline-block">Modifier</a>

    <form action="{{ route('employees.destroy', $e->id) }}" method="POST" class="inline-block">
        @csrf @method('DELETE')
        <button type="submit" class="text-red-600">Supprimer</button>
    </form>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div></div></div>
</x-app-layout>