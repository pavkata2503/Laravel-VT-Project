<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Преподаватели</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('instructors.create') }}" class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">Добави нов</a>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <table class="w-full text-left">
                <thead><tr class="border-b"><th>Име</th><th>Email</th><th>Действия</th></tr></thead>
                <tbody>
                    @foreach($instructors as $instructor)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2">{{ $instructor->name }}</td>
                        <td class="p-2">{{ $instructor->email }}</td>
                        <td class="p-2 flex space-x-2">
                            <a href="{{ route('instructors.edit', $instructor) }}" class="text-yellow-600">Редакция</a>
                            <form action="{{ route('instructors.destroy', $instructor) }}" method="POST" onsubmit="return confirm('Сигурни ли сте?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Изтрий</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $instructors->links() }}
        </div>
    </div></div>
</x-app-layout>