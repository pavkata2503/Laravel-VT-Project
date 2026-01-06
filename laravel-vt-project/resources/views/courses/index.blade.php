<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Списък с курсове') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Филтри</h3>
                    <a href="{{ route('courses.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                        + Добави нов курс
                    </a>
                </div>

                <form method="GET" action="{{ route('courses.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <input type="text" name="search" placeholder="Име на курс..." value="{{ request('search') }}" 
                           class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    
                    <input type="date" name="date" value="{{ request('date') }}" 
                           class="border-gray-300 rounded-md shadow-sm">

                    <select name="instructor_id" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Всички преподаватели --</option>
                        @foreach($instructors as $inst)
                            <option value="{{ $inst->id }}" {{ request('instructor_id') == $inst->id ? 'selected' : '' }}>
                                {{ $inst->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="organization_id" class="border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Всички организации --</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                                {{ $org->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex space-x-2">
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700 w-full">Търси</button>
                        <a href="{{ route('courses.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 flex items-center justify-center">X</a>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6">Курс</th>
                                <th class="py-3 px-6">Дата</th>
                                <th class="py-3 px-6">Място</th>
                                <th class="py-3 px-6">Преподавател</th>
                                <th class="py-3 px-6">Файл</th>
                                <th class="py-3 px-6 text-center">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            @forelse($courses as $course)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-3 px-6 font-bold">{{ $course->title }}</td>
                                <td class="py-3 px-6">{{ $course->start_date }} <br> <span class="text-xs text-gray-400">{{ $course->duration }} часа</span></td>
                                <td class="py-3 px-6">{{ $course->location->name }}</td>
                                <td class="py-3 px-6">
                                    <div class="flex flex-col">
                                        <span>{{ $course->instructor->name }}</span>
                                        <span class="text-xs text-gray-400">{{ $course->organization->name }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-6">
                                    @if($course->image_path)
                                        <a href="{{ Storage::url($course->image_path) }}" target="_blank" class="text-blue-500 underline">Изтегли</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <div class="flex item-center justify-center space-x-4">
                                        <a href="{{ route('courses.edit', $course) }}" class="text-yellow-500 hover:text-yellow-700 transform hover:scale-110">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Сигурни ли сте, че искате да изтриете този курс?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 transform hover:scale-110">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-3 px-6 text-center">Няма намерени курсове.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <div class="mt-4">
                        {{ $courses->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>