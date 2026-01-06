<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\Organization;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // ПОКАЗВАНЕ НА ВСИЧКИ КУРСОВЕ + ТЪРСЕНЕ
    public function index(Request $request)
    {
        // Започваме заявка към базата и зареждаме връзките (за по-бързо действие)
        $query = Course::with(['instructor', 'organization', 'location']);

        // 1. Търсене по име на курс
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 2. Търсене по дата
        if ($request->filled('date')) {
            $query->whereDate('start_date', $request->date);
        }

        // 3. Търсене по Преподавател
        if ($request->filled('instructor_id')) {
            $query->where('instructor_id', $request->instructor_id);
        }

        // 4. Търсене по Организация
        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        // Взимаме резултатите, сортирани по най-нови, 10 на страница
        $courses = $query->latest()->paginate(10);

        // Трябват ни списъците, за да напълним филтрите (dropdown менютата)
        $instructors = Instructor::all();
        $organizations = Organization::all();

        return view('courses.index', compact('courses', 'instructors', 'organizations'));
    }

    // ФОРМА ЗА НОВ ЗАПИС
    public function create()
    {
        // Трябва да пратим всички опции към View-то, за да ги изберем от менютата
        $instructors = Instructor::all();
        $organizations = Organization::all();
        $locations = Location::all();
        
        return view('courses.create', compact('instructors', 'organizations', 'locations'));
    }

    // ЗАПИСВАНЕ В БАЗАТА (STORE)
    public function store(Request $request)
    {
        // 1. Валидация
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'duration' => 'required|integer',
            'instructor_id' => 'required',
            'organization_id' => 'required',
            'location_id' => 'required',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048' // Валидация за файл
        ]);

        // 2. Качване на файл (ако има)
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('course_uploads', 'public');
        }

        // 3. Създаване на записа
        Course::create([
            'title' => $request->title,
            'start_date' => $request->start_date,
            'duration' => $request->duration,
            'instructor_id' => $request->instructor_id,
            'organization_id' => $request->organization_id,
            'location_id' => $request->location_id,
            'image_path' => $path
        ]);

        return redirect()->route('courses.index')->with('success', 'Курсът е добавен успешно!');
    }

    // ФОРМА ЗА РЕДАКЦИЯ
    public function edit(Course $course)
    {
        $instructors = Instructor::all();
        $organizations = Organization::all();
        $locations = Location::all();

        return view('courses.edit', compact('course', 'instructors', 'organizations', 'locations'));
    }

    // ОБНОВЯВАНЕ (UPDATE)
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'duration' => 'required|integer',
            'instructor_id' => 'required',
            // ... останалите валидации
        ]);

        $data = $request->except('image');

        // Логика за смяна на снимката
        if ($request->hasFile('image')) {
            // Изтриваме старата, ако има
            if ($course->image_path) {
                Storage::disk('public')->delete($course->image_path);
            }
            $data['image_path'] = $request->file('image')->store('course_uploads', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Курсът е обновен!');
    }

    // ИЗТРИВАНЕ
    public function destroy(Course $course)
    {
        // Изтриваме файла от диска
        if ($course->image_path) {
            Storage::disk('public')->delete($course->image_path);
        }
        
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Курсът е изтрит!');
    }
}