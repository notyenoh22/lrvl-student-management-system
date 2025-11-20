<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Teacher; // Add this import
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::withCount('students')->with('teacher')->latest()->get();
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = Teacher::all(); // Now this will work
        return view('classes.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'required|string|max:10',
            'description' => 'nullable|string',
            'teacher_id' => 'nullable|exists:teachers,id'
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $class)
    {
        $students = $class->students()->with('schoolClass')->get();
        return view('classes.show', compact('class', 'students'));
    }

    public function edit(SchoolClass $class)
    {
        $teachers = Teacher::all(); // Now this will work
        return view('classes.edit', compact('class', 'teachers'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'required|string|max:10',
            'description' => 'nullable|string',
            'teacher_id' => 'nullable|exists:teachers,id'
        ]);

        $class->update($validated);

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}