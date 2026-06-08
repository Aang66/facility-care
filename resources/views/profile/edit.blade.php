<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-white">Profil</h1>
        <p class="text-sm text-gray-400 mt-1">Kelola informasi akun Anda.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
