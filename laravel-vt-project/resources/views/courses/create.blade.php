<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Добави нов курс</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Име на курса</label>
                                <input type="text" name="title" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Дата на провеждане</label>
                                <input type="date" name="start_date" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Времетраене (часове)</label>
                                <input type="number" name="duration" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Преподавател</label>
                                <select name="instructor_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach($instructors as $inst)
                                        <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Организация</label>
                                <select name="organization_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach($organizations as $org)
                                        <option value="{{ $org->id }}">{{ $org->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Населено място</label>
                                <select name="location_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 mb-6">
                        <label class="block text-sm font-medium text-gray-700">Прикачи файл (Изображение или PDF)</label>
                        <input type="file" name="image" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('courses.index') }}" class="mr-4 text-gray-600 hover:text-gray-900 font-bold py-2 px-4">Отказ</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded hover:bg-indigo-700">
                            Запази курса
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>