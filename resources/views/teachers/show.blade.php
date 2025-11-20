@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-tie text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ $teacher->name }}</h2>
                        <p class="text-primary-100">{{ $teacher->subject_specialization }}</p>
                    </div>
                </div>
                <a href="{{ route('teachers.index') }}" 
                   class="bg-white/20 text-white px-4 py-2 rounded-lg hover:bg-white/30 transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back</span>
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Contact Information</h3>
                        <div class="space-y-3">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-envelope mr-3 text-primary-500 w-5"></i>
                                <span>{{ $teacher->email }}</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-phone mr-3 text-primary-500 w-5"></i>
                                <span>{{ $teacher->phone }}</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-award mr-3 text-primary-500 w-5"></i>
                                <span>{{ $teacher->years_of_experience }} years of experience</span>
                            </div>
                        </div>
                    </div>

                    @if($teacher->bio)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Bio</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $teacher->bio }}</p>
                    </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Assigned Classes ({{ $classes->count() }})</h3>
                        @if($classes->count() > 0)
                            <div class="space-y-3">
                                @foreach($classes as $class)
                                <div class="bg-white rounded-lg p-3 border border-gray-200">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-semibold text-gray-800">{{ $class->name }}</h4>
                                            <p class="text-sm text-gray-600">Section: {{ $class->section }}</p>
                                            <p class="text-xs text-gray-500 mt-1">{{ $class->students_count }} students</p>
                                        </div>
                                        <a href="{{ route('classes.show', $class) }}" 
                                           class="text-primary-600 hover:text-primary-700 text-sm">
                                            View
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-chalkboard text-3xl text-gray-300 mb-2"></i>
                                <p class="text-gray-500">No classes assigned yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-8 flex space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('teachers.edit', $teacher) }}" 
                   class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-3 rounded-lg transition-all duration-200 flex items-center space-x-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit Teacher</span>
                </a>
                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-3 rounded-lg transition-all duration-200 flex items-center space-x-2"
                            onclick="return confirm('Are you sure you want to delete this teacher?')">
                        <i class="fas fa-trash"></i>
                        <span>Delete Teacher</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection