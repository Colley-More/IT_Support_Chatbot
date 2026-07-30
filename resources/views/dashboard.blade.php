<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white">
            My Dashboard
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow">
                <h1 class="text-3xl font-bold text-red-600">Welcome, {{ auth()->user()?->name ?? 'User' }}</h1>
                <p class="mt-2 text-gray-600">Your dashboard has been simplified so it is easy to use and maintain.</p>
            </div>
        </div>
    </div>
</x-app-layout>
