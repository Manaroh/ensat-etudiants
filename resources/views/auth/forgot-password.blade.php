<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-7">
                <div class="text-center mb-6">
                    <div class="mx-auto w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 15v2m0-10v2m-7 4h14"/>
                        </svg>
                    </div>
                    <h1 class="mt-4 text-2xl font-bold text-gray-900">Mot de passe oublié</h1>
                    <p class="mt-1 text-sm text-gray-500">Saisissez votre email pour recevoir le lien</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email"
                                      class="mt-1 block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                      type="email"
                                      name="email"
                                      :value="old('email')"
                                      required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <button type="submit"
                            class="w-full inline-flex justify-center items-center px-4 py-3 rounded-xl
                                   bg-indigo-600 hover:bg-indigo-700 text-white font-semibold
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                   transition">
                        {{ __('Envoyer le lien') }}
                    </button>

                    <p class="text-center text-sm text-gray-600">
                        <a class="text-indigo-700 hover:text-indigo-900 underline font-semibold"
                           href="{{ route('login') }}">
                            Retour à la connexion
                        </a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
