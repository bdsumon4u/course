@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
        <a 
            href="{{ route('courses.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
            Create New Course
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if ($courses->isEmpty())
        <div class="bg-white shadow-sm rounded-lg p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No courses</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by creating a new course.</p>
            <div class="mt-6">
                <a 
                    href="{{ route('courses.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create New Course
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($courses as $course)
                <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-200">
                    @if ($course->feature_image_path)
                        <img 
                            src="{{ asset('storage/' . $course->feature_image_path) }}" 
                            alt="{{ $course->title }}"
                            class="w-full h-48 object-cover"
                        >
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <h2 class="text-xl font-semibold text-gray-900">{{ $course->title }}</h2>
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                @if($course->level === 'beginner') bg-green-100 text-green-800
                                @elseif($course->level === 'intermediate') bg-yellow-100 text-yellow-800
                                @elseif($course->level === 'advanced') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($course->level ?? 'N/A') }}
                            </span>
                        </div>
                        
                        @if ($course->category)
                            <p class="text-sm text-gray-600 mb-2">{{ $course->category }}</p>
                        @endif
                        
                        @if ($course->summary)
                            <p class="text-sm text-gray-700 mb-4 line-clamp-2">{{ Str::limit($course->summary, 100) }}</p>
                        @endif
                        
                        <div class="flex items-center justify-between mb-4">
                            <div class="text-2xl font-bold text-gray-900">
                                @if ($course->price == 0)
                                    Free
                                @else
                                    ${{ number_format($course->price, 2) }}
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $course->modules->count() }} module(s)
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                            <span>{{ $course->modules->sum(fn($module) => $module->contents->count()) }} content items</span>
                            <span>{{ $course->created_at->format('M d, Y') }}</span>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex space-x-2">
                                @if ($course->modules->isNotEmpty())
                                    <span class="text-xs text-blue-600 font-medium">
                                        {{ $course->modules->count() }} Module(s)
                                    </span>
                                @endif
                                @if ($course->category)
                                    <span class="text-xs text-gray-500">•</span>
                                    <span class="text-xs text-gray-600">{{ $course->category }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

