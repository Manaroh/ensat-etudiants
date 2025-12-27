<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-7">
                <div class="text-center mb-6">
                    <div class="mx-auto w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 8l9 6 9-6"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21 8v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8"/>
                        </svg>
                    </div>
                    <h1 class="mt-4 text-2xl font-bold text-gray-900">Vérification Email</h1>
                    <p class="mt-1 text-sm text-gray-500">Veuillez confirmer votre adresse email</p>
                </div>

                <div class="text-sm text-gray-600 mb-4">
                    {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-4 font-medium text-sm text-green-700 bg-green-50 border border-green-100 p-3 rounded-xl">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif

                <div class="mt-4 flex items-center justify-between">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex justify-center items-center px-4 py-2 rounded-xl
                                       bg-indigo-600 hover:bg-indigo-700 text-white font-semibold
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                       transition">
                            {{ __('Resend Verification Email') }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="underline text-sm text-indigo-700 hover:text-indigo-900 font-semibold">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>

                <div class="mt-6 text-center">
                    <a class="text-sm text-indigo-700 hover:text-indigo-900 underline font-semibold"
                       href="{{ route('login') }}">
                        Retour à la connexion
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
