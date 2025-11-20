@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Classes</h1>
            <p class="text-gray-600 mt-2">Manage classes and teacher assignments</p>
        </div>
        <a href="{{ route('classes.create') }}" 
           class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-200 flex items-center space-x-2 card-hover">
            <i class="fas fa-plus"></i>
            <span>Add New Class</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($classes as $class)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $class->name }}</h3>
                    <p class="text-primary-100">Section: {{ $class->section }}</p>
                </div>
                <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-medium">
                    {{ $class->students_count }} students
                </span>
            </div>
        </div>
        
        <div class="p-6">
            <p class="text-gray-600 mb-4 leading-relaxed">
                {{ $class->description ?: 'No description provided.' }}
            </p>
            
            @if($class->teacher)
            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg mb-4">
                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-tie text-primary-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ $class->teacher->name }}</p>
                    <p class="text-xs text-gray-600">{{ $class->teacher->subject_specialization }}</p>
                </div>
            </div>
            @else
            <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg mb-4">
                <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                <p class="text-sm text-yellow-700">No teacher assigned</p>
            </div>
            @endif

            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                <div class="flex space-x-2">
                    <a href="{{ route('classes.show', $class) }}" 
                       class="w-8 h-8 bg-primary-50 text-primary-600 rounded-lg flex items-center justify-center hover:bg-primary-100 transition-colors duration-200"
                       title="View">
                        <i class="fas fa-eye text-sm"></i>
                    </a>
                    <a href="{{ route('classes.edit', $class) }}" 
                       class="w-8 h-8 bg-green-50 text-green-600 rounded-lg flex items-center justify-center hover:bg-green-100 transition-colors duration-200"
                       title="Edit">
                        <i class="fas fa-edit text-sm"></i>
                    </a>
                </div>
                <form action="{{ route('classes.destroy', $class) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-8 h-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-colors duration-200"
                            title="Delete"
                            onclick="return confirm('Are you sure? This will also delete all students in this class.')">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <i class="fas fa-chalkboard text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Classes Found</h3>
            <p class="text-gray-500 mb-6">Get started by creating your first class.</p>
            <a href="{{ route('classes.create') }}" 
               class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-200 inline-flex items-center space-x-2">
                <i class="fas fa-plus"></i>
                <span>Create First Class</span>
            </a>
        </div>
    </div>
    @endforelse
</div>
@endsection