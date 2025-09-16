<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-16">
            <span class="text-blue-700">{{auth()->user()->registration_number}}</span>
            {{ __('  Update Your Profile Information and Password ') }}
        </h2>
    </x-slot>

    <div class='py-12 float-left py-16 px-8 mt-8' style="width: 78%">
        <div class="flex mx-auto sm:px-6 lg:px-8 space-y-6" style="justify-content:space-around">

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    @include('profile.partials.update-profile-information-form')
            </div>

             @include('profile.partials.update-password-form')

            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div> --}}
        </div>
    </div>
</x-app-layout>
