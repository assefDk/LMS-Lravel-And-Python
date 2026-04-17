<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{

    public function index()
    {
        $students = User::where('role', 'student')->get();
        return view('admin.users.index', ['users' => $students]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'student',
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Teacher created successfully.');
    }

    // Show the form for editing the specified user.
    public function edit($id)
    {
        $student = User::findOrFail($id);
        return view('admin.users.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $student->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $student->name = $request->name;
        $student->email = $request->email;
        if ($request->filled('password')) {
            $student->password = bcrypt($request->password);
        }
        $student->save();

        return redirect()->route('admin.users.index')->with('success', 'Student updated successfully');
    }

    public function destroy($id)
    {
        $teacher = User::findOrFail($id);
        $teacher->delete();

        return redirect()->route('admin.users.index')->with('success', 'Student deleted successfully.');
    }




}
