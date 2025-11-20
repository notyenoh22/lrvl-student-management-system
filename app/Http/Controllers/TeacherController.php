<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::withCount('schoolClasses')->latest()->get();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers',
            'phone' => 'required|string|max:20',
            'subject_specialization' => 'required|string|max:255',
            'years_of_experience' => 'required|integer|min:0',
            'bio' => 'nullable|string'
        ]);
    
        Teacher::create($validated);
    
        return redirect()->route('teachers.index')
            ->with('success', 'Teacher created successfully.');
    }
    

    public function show(Teacher $teacher)
    {
        $classes = $teacher->schoolClasses()->withCount('students')->get();
        return view('teachers.show', compact('teacher', 'classes'));
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:teachers,email,' . $teacher->id,
        'phone' => 'required|string|max:20',
        'subject_specialization' => 'required|string|max:255',
        'years_of_experience' => 'required|integer|min:0',
        'bio' => 'nullable|string'
    ]);

    $teacher->update($validated);

    return redirect()->route('teachers.index')
        ->with('success', 'Teacher updated successfully.');
}

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }
}