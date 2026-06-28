<x-app-layout>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4">Nouveau Département</h3>
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Nom :</label>
                <input type="text" name="nom" class="w-full border rounded p-2">
                @error('nom') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
            <div class="mb-4">
                <label>Localisation :</label>
                <input type="text" name="localisation" class="w-full border rounded p-2">
            </div>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Enregistrer</button>
        </form>
    </div></div></div>
</x-app-layout>