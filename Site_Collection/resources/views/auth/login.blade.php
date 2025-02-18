<x-guest-layout>
    <h2 class="text-center text-2xl font-bold text-indigo-600 mb-6">{{ __('Connexion') }}</h2>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" class="mt-1 w-full border border-indigo-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="flex items-center mt-2">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-2 focus:ring-indigo-500" name="remember">
            <label for="remember_me" class="ms-2 text-sm text-gray-600">{{ __('Se souvenir de moi') }}</label>
        </div>
        <div class="mt-4">
            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-50">
                {{ __('Se connecter') }}
            </button>
        </div>
        <div class="flex justify-between items-center mt-4">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-indigo-600 hover:text-indigo-500 text-sm">
                    {{ __('Mot de passe oublié ?') }}
                </a>
            @endif
            <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-500 text-sm">
                {{ __('Pas encore inscrit ? Inscrivez-vous') }}
            </a>
        </div>
    </form>
</x-guest-layout>
