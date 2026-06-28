<x-app-layout>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4">Modifier la fiche de l'Employé : {{ $employee->prenom }} {{ $employee->nom }}</h3>
        
        <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="grid grid-cols-2 gap-4">
                <div class="mb-2">
                    <label class="block text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" name="nom" value="{{ $employee->nom }}" class="w-full border p-2 rounded">
                    @error('nom') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
                
                <div class="mb-2">
                    <label class="block text-sm font-medium text-gray-700">Prénom</label>
                    <input type="text" name="prenom" value="{{ $employee->prenom }}" class="w-full border p-2 rounded">
                    @error('prenom') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-2">
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ $employee->email }}" class="w-full border p-2 rounded">
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-2">
                <label class="block text-sm font-medium text-gray-700">Fonction / Poste</label>
                <input type="text" name="fonction" value="{{ $employee->fonction }}" class="w-full border p-2 rounded">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="mb-2">
                    <label class="block text-sm font-medium text-gray-700">Salaire (DH)</label>
                    <input type="number" name="salaire" value="{{ $employee->salaire }}" class="w-full border p-2 rounded">
                </div>
                
                <div class="mb-2">
                    <label class="block text-sm font-medium text-gray-700">Date d'embauche</label>
                    <input type="date" name="date_embauche" value="{{ $employee->date_embauche }}" class="w-full border p-2 rounded">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Département affecté</label>
                <select name="department_id" class="w-full border p-2 rounded">
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ $employee->department_id == $d->id ? 'selected' : '' }}>
                            {{ $d->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Nouvelle Photo (laisser vide pour conserver l'actuelle)</label>
                @if($employee->photo)
                    <div class="mb-2">
                        <p class="text-xs text-gray-500 mb-1">Photo actuelle :</p>
                        <img src="{{ asset('storage/' . $employee->photo) }}" width="60" class="rounded shadow-sm">
                    </div>
                @endif
                <input type="file" name="photo" class="w-full text-sm">
                @error('photo') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded font-bold hover:bg-yellow-600">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('employees.index') }}" class="text-gray-600 ml-4">Annuler</a>
            </div>
        </form>
    </div></div></div>
</x-app-layout>