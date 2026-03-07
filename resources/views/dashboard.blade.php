<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-blue-700 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg border border-blue-100">

                <div class="p-6 text-blue-700 font-semibold text-lg">
                    {{ __("You're logged in!") }}
                </div>

                <div class="px-6 pb-6 text-blue-600">
                    Click on the <span class="font-semibold text-blue-700">Task</span> tab on the navigation bar to start managing your tasks.
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
