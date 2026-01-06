<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    // 1. Списък с организации
    public function index()
    {
        // Взимаме организациите, сортирани по най-нови, 10 на страница
        $organizations = Organization::latest()->paginate(10);
        return view('organizations.index', compact('organizations'));
    }

    // 2. Форма за добавяне
    public function create()
    {
        return view('organizations.create');
    }

    // 3. Запазване в базата
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Organization::create($request->all());

        return redirect()->route('organizations.index')
                         ->with('success', 'Организацията е добавена успешно!');
    }

    // 4. Форма за редакция
    public function edit(Organization $organization)
    {
        return view('organizations.edit', compact('organization'));
    }

    // 5. Обновяване на данните
    public function update(Request $request, Organization $organization)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $organization->update($request->all());

        return redirect()->route('organizations.index')
                         ->with('success', 'Организацията е обновена!');
    }

    // 6. Изтриване
    public function destroy(Organization $organization)
    {
        $organization->delete();

        return redirect()->route('organizations.index')
                         ->with('success', 'Организацията е изтрита!');
    }
}