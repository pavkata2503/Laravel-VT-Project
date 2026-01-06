<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Редакция на локация</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 max-w-lg">
                
                <form action="{{ route('locations.update', $location) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-bold mb-2">Име на зала/сграда:</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label for="city" class="block text-gray-700 font-bold mb-2">Град:</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $location->city) }}" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label for="address" class="block text-gray-700 font-bold mb-2">Адрес:</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $location->address) }}" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="flex justify-end space-x-2 mt-6">
                        <a href="{{ route('locations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Отказ</a>
                        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Обнови</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>