<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-7">
                <div class="text-center mb-6">
                    <div class="mx-auto w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 11c0 1.657-1.343 3-3 3H7a3 3 0 110-6h2c1.657 0 3 1.343 3 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 11c0-1.657 1.343-3 3-3h2a3 3 0 110 6h-2c-1.657 0-3-1.343-3-3z"/>
                        </svg>
                    </div>
                    <h1 class="mt-4 text-2xl font-bold text-gray-900">Réinitialisation</h1>
                    <p class="mt-1 text-sm text-gray-500">Choisissez un nouveau mot de passe</p>
                </div>

                <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email"
                                      class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      type="email"
                                      name="email"
                                      :value="old('email', $request->email)"
                                      required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Nouveau mot de passe')" />
                        <x-text-input id="password"
                                      class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      type="password"
                                      name="password"
                                      required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirmer')" />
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
                        {{ __('Réinitialiser') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
