<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Редакция на преподавател</h2></x-slot>
    <div class="py-12"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
        <form action="{{ route('instructors.update', $instructor) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-4">
                <label>Име</label>
                <input type="text" name="name" value="{{ $instructor->name }}" class="w-full border rounded p-2" required>
            </div>
            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" value="{{ $instructor->email }}" class="w-full border rounded p-2">
            </div>
            <button class="bg-blue-500 text-white px-4 py-2 rounded">Обнови</button>
        </form>
    </div></div>
</x-app-layout>