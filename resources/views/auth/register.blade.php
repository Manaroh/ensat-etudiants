<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-7">
                <div class="text-center mb-6">
                    <div class="mx-auto w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 7a4 4 0 108 0 4 4 0 00-8 0z"/>
                        </svg>
                    </div>
                    <h1 class="mt-4 text-2xl font-bold text-gray-900">Inscription</h1>
                    <p class="mt-1 text-sm text-gray-500">Créer un compte</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-input-label for="name" :value="__('Nom complet')" />
                        <x-text-input id="name"
                                      class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      type="text"
                                      name="name"
                                      :value="old('name')"
                                      required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email"
                                      class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      type="email"
                                      name="email"
                                      :value="old('email')"
                                      required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Mot de passe')" />
                        <x-text-input id="password"
                                      class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      type="password"
                                      name="password"
                                      required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
                        <x-text-input id="password_confirmation"
                                      class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      type="password"
                                      name="password_confirmation"
                                      required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit"
                            class="w-full inline-flex justify-center items-center px-4 py-3 rounded-xl
                                   bg-indigo-600 hover:bg-indigo-700 text-white font-semibold
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                   transition">
                        {{ __('S’inscrire') }}
                    </button>

                    <p class="text-center text-sm text-gray-600">
                        Déjà un compte ?
                        <a class="text-indigo-700 hover:text-indigo-900 underline font-semibold"
                           href="{{ route('login') }}">
                            Se connecter
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
