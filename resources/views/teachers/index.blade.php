@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Teachers</h1>
            <p class="text-gray-600 mt-2">Manage faculty members and their assignments</p>
        </div>
        <a href="{{ route('teachers.create') }}" 
           class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-200 flex items-center space-x-2 card-hover">
            <i class="fas fa-plus"></i>
            <span>Add New Teacher</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($teachers as $teacher)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-tie text-white text-xl"></i>
                </div>
                <span class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-medium">
                    {{ $teacher->school_classes_count }} classes
                </span>
            </div>
            <h3 class="text-lg font-bold text-white mt-3">{{ $teacher->name }}</h3>
            <p class="text-primary-100 text-sm">{{ $teacher->subject_specialization }}</p>
        </div>
        
        <div class="p-6">
            <div class="space-y-3">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-envelope mr-3 text-primary-500"></i>
                    <span class="truncate">{{ $teacher->email }}</span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-phone mr-3 text-primary-500"></i>
                    <span>{{ $teacher->phone }}</span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-award mr-3 text-primary-500"></i>
                    <span>{{ $teacher->years_of_experience }} years experience</span>
                </div>
            </div>

            @if($teacher->bio)
            <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 line-clamp-2">{{ $teacher->bio }}</p>
            </div>
            @endif

            <div class="mt-6 flex justify-between items-center">
                <div class="flex space-x-2">
                    <a href="{{ route('teachers.show', $teacher) }}" 
                       class="w-8 h-8 bg-primary-50 text-primary-600 rounded-lg flex items-center justify-center hover:bg-primary-100 transition-colors duration-200"
                       title="View">
                        <i class="fas fa-eye text-sm"></i>
                    </a>
                    <a href="{{ route('teachers.edit', $teacher) }}" 
                       class="w-8 h-8 bg-green-50 text-green-600 rounded-lg flex items-center justify-center hover:bg-green-100 transition-colors duration-200"
                       title="Edit">
                        <i class="fas fa-edit text-sm"></i>
                    </a>
                </div>
                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-8 h-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-colors duration-200"
                            title="Delete"
                            onclick="return confirm('Are you sure you want to delete this teacher?')">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <i class="fas fa-user-tie text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Teachers Found</h3>
            <p class="text-gray-500 mb-6">Get started by adding your first teacher to the system.</p>
            <a href="{{ route('teachers.create') }}" 
               class="bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-200 inline-flex items-center space-x-2">
                <i class="fas fa-plus"></i>
                <span>Add First Teacher</span>
            </a>
        </div>
    </div>
    @endforelse
</div>
@endsection