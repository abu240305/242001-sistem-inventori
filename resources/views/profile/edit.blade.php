<x-app-layout>
    <x-slot name="header">
        <h1 class="text-base sm:text-lg font-extrabold tracking-tight uppercase">
            {{ __('Profile') }}
        </h1>
    </x-slot>

    <div class="space-y-6 max-w-3xl">
        <div class="nb-card p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="nb-card p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="nb-card p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
