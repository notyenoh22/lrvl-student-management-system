@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $class->name }}</h2>
                    <p class="text-primary-100">Section: {{ $class->section }}</p>
                    @if($class->description)
                    <p class="text-primary-100 mt-2">{{ $class->description }}</p>
                    @endif
                </div>
                <a href="{{ route('classes.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back</span>
                </a>
            </div>
        </div>

        <div class="p-6">
            <!-- Teacher Information -->
            @if($class->teacher)
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl p-6 mb-8">
                <h3 class="text-lg font-semibold text-green-800 mb-4">Assigned Teacher</h3>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-tie text-white text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-green-900">{{ $class->teacher->name }}</h4>
                        <p class="text-green-700">{{ $class->teacher->subject_specialization }}</p>
                        <p class="text-green-600 text-sm">{{ $class->teacher->years_of_experience }} years experience</p>
                        <p class="text-green-600 text-sm">{{ $class->teacher->email }}</p>
                    </div>
                </div>
                @if($class->teacher->bio)
                <div class="mt-4 p-3 bg-white/50 rounded-lg">
                    <p class="text-green-700 text-sm">{{ $class->teacher->bio }}</p>
                </div>
                @endif
            </div>
            @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-8">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-xl"></i>
                    <div>
                        <h3 class="text-lg font-semibold text-yellow-800">No Teacher Assigned</h3>
                        <p class="text-yellow-700">This class doesn't have an assigned teacher yet.</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Students in this Class ({{ $students->count() }})</h3>
                
                @if($students->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($students as $student)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-r from-primary-500 to-primary-600 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">{{ substr($student->name, 0, 1) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $student->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student->phone }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ \Carbon\Carbon::parse($student->date_of_birth)->age }} years
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('students.show', $student) }}" class="text-primary-600 hover:text-primary-900 bg-primary-50 hover:bg-primary-100 p-2 rounded-lg transition-colors duration-200">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-12 bg-gray-50 rounded-xl">
                    <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg mb-2">No students in this class yet.</p>
                    <a href="{{ route('students.create') }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                        Add students to this class →
                    </a>
                </div>
                @endif
            </div>
        </div>

        <div class="mt-8 flex space-x-4 p-6 border-t border-gray-200">
            <a href="{{ route('classes.edit', $class) }}" 
               class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-3 rounded-lg transition-all duration-200 flex items-center space-x-2">
                <i class="fas fa-edit"></i>
                <span>Edit Class</span>
            </a>
            <form action="{{ route('classes.destroy', $class) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-3 rounded-lg transition-all duration-200 flex items-center space-x-2"
                        onclick="return confirm('Are you sure? This will also delete all students in this class.')">
                    <i class="fas fa-trash"></i>
                    <span>Delete Class</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection