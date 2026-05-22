<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Exprimer un Besoin</h2>
                    
                    <form method="POST" action="{{ route('besoins.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="categorie" class="block text-sm font-medium text-gray-700">Catégorie</label>
                            <select id="categorie" name="categorie" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Sélectionnez une catégorie</option>
                                <option value="Eau" {{ old('categorie') == 'Eau' ? 'selected' : '' }}>Eau</option>
                                <option value="Électricité" {{ old('categorie') == 'Électricité' ? 'selected' : '' }}>Électricité</option>
                                <option value="Route" {{ old('categorie') == 'Route' ? 'selected' : '' }}>Route</option>
                                <option value="Santé" {{ old('categorie') == 'Santé' ? 'selected' : '' }}>Santé</option>
                                <option value="Éducation" {{ old('categorie') == 'Éducation' ? 'selected' : '' }}>Éducation</option>
                            </select>
                            @error('categorie')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="priorite" class="block text-sm font-medium text-gray-700">Priorité</label>
                            <select id="priorite" name="priorite" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Sélectionnez la priorité</option>
                                <option value="Faible" {{ old('priorite') == 'Faible' ? 'selected' : '' }}>Faible</option>
                                <option value="Moyenne" {{ old('priorite') == 'Moyenne' ? 'selected' : '' }}>Moyenne</option>
                                <option value="Haute" {{ old('priorite') == 'Haute' ? 'selected' : '' }}>Haute</option>
                            </select>
                            @error('priorite')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea id="description" name="description" rows="4" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Décrivez votre besoin en détail...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <button type="submit"
                                class="flex justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                Enregistrer le besoin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
