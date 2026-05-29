<x-layouts.filepond-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('ui.profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div>
                    <livewire:pages.profile.photos />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div>
                    <livewire:pages.profile.description />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div class="max-w-2xl">
                    <livewire:pages.profile.address />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div>
                    <livewire:pages.profile.information />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div>
                    <livewire:pages.profile.about-me />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div>
                    <livewire:pages.profile.home-life />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div>
                    <livewire:pages.profile.hobbies />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg ring-1 ring-gray-300 dark:ring-gray-900">
                <div>
                    <livewire:pages.profile.i-am-looking-for />
                </div>
            </div>
        </div>
    </div>
</x-layouts.filepond-layout>
