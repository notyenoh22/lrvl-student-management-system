@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Student Details</h2>
            <a href="{{ route('students.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Back to Students
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <p class="mt-1 text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <p class="mt-1 text-gray-900">{{ $student->phone }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                    <p class="mt-1 text-gray-900">{{ $student->date_of_birth->format('F j, Y') }}</p>
                    <p class="text-sm text-gray-500">Age: {{ $student->date_of_birth->age }} years</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Class</label>
                    <p class="mt-1">
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                            {{ $student->schoolClass->name }} - {{ $student->schoolClass->section }}
                        </span>
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Address</label>
                    <p class="mt-1 text-gray-900">{{ $student->address }}</p>
                </div>
            </div>
        </div>

        <div class="mt-8 flex space-x-4">
            <a href="{{ route('students.edit', $student) }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded flex items-center">
                <i class="fas fa-edit mr-2"></i> Edit Student
            </a>
            <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded flex items-center"
                        onclick="return confirm('Are you sure you want to delete this student?')">
                    <i class="fas fa-trash mr-2"></i> Delete Student
                </button>
            </form>
        </div>
    </div>
</div>
@endsection