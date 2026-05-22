<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @if(!Auth::user()->citoyen)
        <script>
            window.location.href = "{{ route('citoyens.create') }}";
        </script>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Bienvenue, {{ Auth::user()->citoyen->prenom }} {{ Auth::user()->citoyen->nom }} !</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div class="bg-indigo-50 rounded-lg p-6">
                            <h4 class="text-indigo-900 font-semibold mb-2">Mon Profil</h4>
                            <p class="text-sm text-indigo-700">Localité: {{ Auth::user()->citoyen->localite }}</p>
                            <p class="text-sm text-indigo-700">Téléphone: {{ Auth::user()->citoyen->telephone }}</p>
                        </div>
                        
                        <div class="bg-green-50 rounded-lg p-6">
                            <h4 class="text-green-900 font-semibold mb-2">Mes Besoins</h4>
                            <p class="text-3xl font-bold text-green-700">{{ Auth::user()->citoyen->besoins->count() }}</p>
                            <p class="text-sm text-green-600 mt-2">besoins enregistrés</p>
                        </div>
                        
                        <div class="bg-blue-50 rounded-lg p-6">
                            <h4 class="text-blue-900 font-semibold mb-2">Actions Rapides</h4>
                            <a href="{{ route('besoins.create') }}" class="inline-block mt-2 px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                                Exprimer un besoin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
