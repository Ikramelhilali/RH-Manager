<x-app-layout>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-4">Nouvel Employé</h3>
        <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="nom" placeholder="Nom" class="w-full mb-2 border p-2">
            <input type="text" name="prenom" placeholder="Prénom" class="w-full mb-2 border p-2">
            <input type="email" name="email" placeholder="Email" class="w-full mb-2 border p-2">
            <input type="text" name="fonction" placeholder="Fonction" class="w-full mb-2 border p-2">
            <input type="number" name="salaire" placeholder="Salaire" class="w-full mb-2 border p-2">
            <input type="date" name="date_embauche" class="w-full mb-2 border p-2">
            
            <select name="department_id" class="w-full mb-2 border p-2">
                @foreach($departments as $d)
                    <option value="{{ $d->id }}">{{ $d->nom }}</option>
                @endforeach
            </select>
            
            <input type="file" name="photo" class="w-full mb-4">
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Enregistrer</button>
        </form>
    </div></div></div>
</x-app-layout>