<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Нов преподавател</h2></x-slot>
    <div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
        <form action="{{ route('instructors.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label>Име</label>
                <input type="text" name="name" class="w-full border rounded p-2" required>
            </div>
            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" class="w-full border rounded p-2">
            </div>
            <button class="bg-blue-500 text-white px-4 py-2 rounded">Запази</button>
        </form>
    </div></div>
</x-app-layout>