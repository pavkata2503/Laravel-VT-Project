<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Редактиране: {{ $course->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Име на курса</label>
                                <input type="text" name="title" value="{{ $course->title }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Дата</label>
                                <input type="date" name="start_date" value="{{ $course->start_date }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Времетраене</label>
                                <input type="number" name="duration" value="{{ $course->duration }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Преподавател</label>
                                <select name="instructor_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach($instructors as $inst)
                                        <option value="{{ $inst->id }}" {{ $course->instructor_id == $inst->id ? 'selected' : '' }}>
                                            {{ $inst->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Организация</label>
                                <select name="organization_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach($organizations as $org)
                                        <option value="{{ $org->id }}" {{ $course->organization_id == $org->id ? 'selected' : '' }}>
                                            {{ $org->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Населено място</label>
                                <select name="location_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}" {{ $course->location_id == $loc->id ? 'selected' : '' }}>
                                            {{ $loc->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 mb-6">
                        <label class="block text-sm font-medium text-gray-700">Смяна на файл (остави празно, ако не променяш)</label>
                        <input type="file" name="image" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @if($course->image_path)
                            <p class="text-sm text-gray-500 mt-1">Текущ файл: <a href="{{ Storage::url($course->image_path) }}" class="text-blue-500 underline" target="_blank">Виж тук</a></p>
                        @endif
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('courses.index') }}" class="mr-4 text-gray-600 hover:text-gray-900 font-bold py-2 px-4">Отказ</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded hover:bg-indigo-700">
                            Обнови курса
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>