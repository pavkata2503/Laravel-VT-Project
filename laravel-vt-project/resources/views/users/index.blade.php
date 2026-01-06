<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Администратори</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('users.create') }}" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">Добави Администратор</a>
        <div class="bg-white p-6 rounded shadow">
            <table class="w-full text-left">
                <thead><tr class="border-b"><th>Име</th><th>Email</th><th>Действия</th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="border-b">
                        <td class="p-2">{{ $user->name }}</td>
                        <td class="p-2">{{ $user->email }}</td>
                        <td class="p-2">
                            @if(auth()->id() !== $user->id)
                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Изтриване?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Изтрий</button>
                            </form>
                            @else
                                <span class="text-gray-400">Текущ акаунт</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div></div>
</x-app-layout>