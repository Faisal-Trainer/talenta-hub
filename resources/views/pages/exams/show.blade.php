<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $exam->title }}
        </h2>
    </x-slot>

    <div class="py-12 bg-linear-to-br from-indigo-50 to-purple-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <livewire:exam-player :exam="$exam" />
        </div>
    </div>
</x-app-layout>
