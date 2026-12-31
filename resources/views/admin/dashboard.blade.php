<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cinema Nepal — Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-sm text-gray-500">Movies</p>
                <p class="text-3xl font-bold">{{ $moviesCount }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-sm text-gray-500">Cinemas</p>
                <p class="text-3xl font-bold">{{ $cinemasCount }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-sm text-gray-500">Showtimes</p>
                <p class="text-3xl font-bold">{{ $showtimesCount }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-sm text-gray-500">Bookings</p>
                <p class="text-3xl font-bold">{{ $bookingsCount }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
