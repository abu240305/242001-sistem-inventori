<x-guest-layout>
    <div class="mb-6 pb-4 border-b-2 border-[#111111] dark:border-[#E6E2D8]">
        <h1 class="text-xl font-extrabold uppercase tracking-tight">Masuk Sistem Inventori</h1>
        <p class="text-xs text-[#4B4B45] dark:text-[#A3A8B8] mt-1">Gunakan akun Admin, Manajer, atau Staff yang terdaftar.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-password-input id="password" class="block w-full" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="border-2 border-[#111111] dark:border-[#E6E2D8] bg-white dark:bg-[#11141B] rounded-none text-[#FACC15] checked:bg-[#FACC15] checked:border-[#111111] dark:checked:border-[#E6E2D8] focus:ring-0" name="remember">
                <span class="text-xs font-bold uppercase tracking-wider text-[#4B4B45] dark:text-[#A3A8B8]">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-bold underline underline-offset-4 text-[#4B4B45] dark:text-[#A3A8B8] hover:text-[#111111] dark:hover:text-[#FACC15]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2 flex items-center justify-between gap-3">
            <a href="{{ route('register') }}" class="text-xs font-extrabold uppercase underline underline-offset-4 hover:text-[#2563EB] dark:hover:text-[#FACC15]">
                Daftar Staff
            </a>
            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
