<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestion des Départements</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 rounded-lg shadow">
        <a href="{{ route('departments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Ajouter un Département</a>
        <table class="w-full mt-4 border">
            <thead><tr class="bg-gray-100">
                <th class="border p-2">Nom</th><th class="border p-2">Localisation</th><th class="border p-2">Actions</th>
            </tr></thead>
            <tbody>
                @foreach($departments as $d)
                <tr>
                    <td class="border p-2">{{ $d->nom }}</td>
                    <td class="border p-2">{{ $d->localisation }}</td>
                    <td class="border p-2">
                        <a href="{{ route('departments.edit', $d->id) }}" class="text-yellow-600">Modifier</a>
                        <form action="{{ route('departments.destroy', $d->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 ml-2">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div></div></div>
</x-app-layout>