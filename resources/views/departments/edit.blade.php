<x-app-layout>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4">Modifier le Département</h3>
        
        <form action="{{ route('departments.update', $department->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-4">
                <label class="block font-medium text-sm text-gray-700">Nom :</label>
                <input type="text" name="nom" value="{{ $department->nom }}" class="w-full border rounded p-2 mt-1">
                @error('nom') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="mb-4">
                <label class="block font-medium text-sm text-gray-700">Localisation :</label>
                <input type="text" name="localisation" value="{{ $department->localisation }}" class="w-full border rounded p-2 mt-1">
            </div>
            
            <div class="mb-4">
                <label class="block font-medium text-sm text-gray-700">Description :</label>
                <textarea name="description" class="w-full border rounded p-2 mt-1">{{ $department->description }}</textarea>
            </div>
            
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-4 py-2 rounded">
                Mettre à jour
            </button>
            <a href="{{ route('departments.index') }}" class="text-gray-600 ml-4">Annuler</a>
        </form>
    </div></div></div>
</x-app-layout>