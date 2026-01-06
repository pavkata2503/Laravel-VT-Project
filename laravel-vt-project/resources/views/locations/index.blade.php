<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Локации / Зали</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <a href="{{ route('locations.create') }}" class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                Добави нова локация
            </a>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2">Име на зала</th>
                            <th class="pb-2">Град</th>
                            <th class="pb-2">Адрес</th>
                            <th class="pb-2">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($locations as $location)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2">{{ $location->name }}</td>
                            <td class="p-2">{{ $location->city }}</td>
                            <td class="p-2 text-gray-600 text-sm">{{ $location->address }}</td>
                            <td class="p-2 flex space-x-2">
                                <a href="{{ route('locations.edit', $location) }}" class="text-yellow-600 hover:text-yellow-800">Редакция</a>
                                
                                <form action="{{ route('locations.destroy', $location) }}" method="POST" onsubmit="return confirm('Сигурни ли сте, че искате да изтриете тази локация?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800">Изтрий</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $locations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>