<x-guest-layout>
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <div class="w-full max-w-md">
            <div class="text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Enrôlement Citoyen</h2>
                <p class="mt-2 text-sm text-gray-600">Complétez votre profil pour accéder au système de recensement</p>
            </div>

            <div class="mt-8">
                <form method="POST" action="{{ route('citoyens.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
                        <input id="nom" name="nom" type="text" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            value="{{ old('nom') }}">
                        @error('nom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
                        <input id="prenom" name="prenom" type="text" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            value="{{ old('prenom') }}">
                        @error('prenom')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                        <input id="telephone" name="telephone" type="text" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            value="{{ old('telephone') }}">
                        @error('telephone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="localite" class="block text-sm font-medium text-gray-700">Localité</label>
                        <select id="localite" name="localite" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Sélectionnez votre localité</option>
                            <option value="Dabou" {{ old('localite') == 'Dabou' ? 'selected' : '' }}>Dabou</option>
                            <option value="Grand-Lahou" {{ old('localite') == 'Grand-Lahou' ? 'selected' : '' }}>Grand-Lahou</option>
                            <option value="Jacqueville" {{ old('localite') == 'Jacqueville' ? 'selected' : '' }}>Jacqueville</option>
                        </select>
                        @error('localite')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="profession" class="block text-sm font-medium text-gray-700">Profession (optionnel)</label>
                        <input id="profession" name="profession" type="text"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            value="{{ old('profession') }}">
                        @error('profession')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit"
                            class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            Enregistrer mon profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
