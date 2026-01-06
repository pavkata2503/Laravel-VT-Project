<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Нов Администратор</h2></x-slot>
    <div class="py-12"><div class="max-w-xl mx-auto bg-white p-8 rounded shadow">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="mb-4"><label>Име</label><input type="text" name="name" class="w-full border rounded p-2" required></div>
            <div class="mb-4"><label>Email</label><input type="email" name="email" class="w-full border rounded p-2" required></div>
            <div class="mb-4"><label>Парола</label><input type="password" name="password" class="w-full border rounded p-2" required></div>
            <button class="bg-green-600 text-white px-4 py-2 rounded">Създай</button>
        </form>
    </div></div>
</x-app-layout>