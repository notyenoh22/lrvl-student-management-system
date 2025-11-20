<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('schoolClass')->latest()->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $classes = SchoolClass::all();
        return view('students.create', compact('classes'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email', // Remove unique validation entirely
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'address' => 'required|string',
            'school_class_id' => 'required|exists:school_classes,id'
        ]);
    
        try {
            Student::create($validated);
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle the duplicate entry error
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return back()->withErrors([
                    'email' => 'A student with this email already exists in the selected class.'
                ])->withInput();
            }
            throw $e;
        }
    
        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }
    
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email', // Remove unique validation entirely
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'address' => 'required|string',
            'school_class_id' => 'required|exists:school_classes,id'
        ]);
    
        try {
            $student->update($validated);
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle the duplicate entry error
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return back()->withErrors([
                    'email' => 'A student with this email already exists in the selected class.'
                ])->withInput();
            }
            throw $e;
        }
    
        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::all();
        return view('students.edit', compact('student', 'classes'));
    }


    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}