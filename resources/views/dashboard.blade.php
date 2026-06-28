<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord - RH Manager') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 font-medium">
                    Bonjour {{ Auth::user()->name }}, ravi de vous revoir ! Vous êtes connecté au système de gestion.
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500 hover:shadow-md transition">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">🏢 Gestion des Départements</h3>
                        <p class="text-gray-600 text-sm mb-4">Ajoutez, modifiez ou listez les différents secteurs et localisations de l'entreprise.</p>
                        <a href="{{ route('departments.index') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded text-sm">
                            Accéder aux Départements &rarr;
                        </a>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500 hover:shadow-md transition">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-2">👥 Gestion des Employés</h3>
                        <p class="text-gray-600 text-sm mb-4">Gérez le personnel, affectez-les à un département, ajustez les salaires et téléversez leurs photos.</p>
                        <a href="{{ route('employees.index') }}" class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded text-sm">
                            Accéder aux Employés &rarr;
                        </a>
                    </div>
                </div>

            </div>

            <div class="mt-8 text-center">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 underline font-medium">
                        🚪 Quitter l'application (Déconnexion)
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>