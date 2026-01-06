<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Организации') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-4">
                <a href="{{ route('organizations.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Добави Организация
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-4 font-semibold">Име на организация</th>
                                <th class="p-4 font-semibold text-right">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($organizations as $organization)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">{{ $organization->name }}</td>
                                <td class="p-4 text-right flex justify-end space-x-4">
                                    
                                    <a href="{{ route('organizations.edit', $organization) }}" class="text-yellow-600 hover:text-yellow-900 font-medium">
                                        Редакция
                                    </a>

                                    <form action="{{ route('organizations.destroy', $organization) }}" method="POST" onsubmit="return confirm('Сигурни ли сте, че искате да изтриете тази организация? Това може да изтрие и свързаните с нея курсове!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                            Изтрий
                                        </button>
                                    </form>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="p-4 text-center text-gray-500">Няма добавени организации.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $organizations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>