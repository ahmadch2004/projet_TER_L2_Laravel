<x-guest-layout>
    <h2 class="text-center text-3xl font-bold text-indigo-600 mb-6">{{ __('Inscription') }}</h2>
    <form class="space-y-4" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="name" :value="__('Nom')" />
                <x-text-input id="name" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="text" name="name" :value="old('name')" required autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="f_name" :value="__('Prénom')" />
                <x-text-input id="f_name" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="text" name="f_name" :value="old('f_name')" autocomplete="f_name" />
                <x-input-error :messages="$errors->get('f_name')" />
            </div>
        </div>
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="email" name="email" :value="old('email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="b_date" :value="__('Date de naissance')" />
                <x-text-input id="b_date" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="date" name="b_date" value="{{ old('b_date') ?? '' }}" />
                <x-input-error :messages="$errors->get('b_date')" />
            </div>

            <div>
                <x-input-label for="ph_number" :value="__('Numéro de téléphone')" />
                <x-text-input id="ph_number" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="tel" name="ph_number" :value="old('ph_number')" autocomplete="tel" />
                <x-input-error :messages="$errors->get('ph_number')" />
            </div>
        </div>
        <div>
            <x-input-label for="address" :value="__('Adresse')" />
            <x-text-input id="address" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="text" name="address" :value="old('address')" autocomplete="address" />
            <x-input-error :messages="$errors->get('address')" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="password" :value="__('Mot de passe')" />
                <x-text-input id="password" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
                <x-text-input id="password_confirmation" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-50">
                {{ __('S\'inscrire') }}
            </button>
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500 text-sm">
                {{ __('Déjà inscrit ? Connectez-vous') }}
            </a>
        </div>
    </form>
    </div>
    </div>
</x-guest-layout>
