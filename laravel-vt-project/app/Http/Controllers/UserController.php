<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create() { return view('users.create'); }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Важно: криптиране на паролата
        ]);

        return redirect()->route('users.index')->with('success', 'Потребителят е създаден.');
    }
    
    // Може да пропуснем Edit/Update за users за краткост, или да е само за името
    public function destroy(User $user) {
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Не можеш да изтриеш себе си!');
        }
        $user->delete();
        return redirect()->route('users.index');
    }
}