@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="space-y-6">
    <div class="flex-between items-center">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            Create New Course
        </a>
    </div>

    @if ($courses->isEmpty())
        <div class="empty-state">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <h3>No courses</h3>
            <p>Get started by creating a new course.</p>
            <div class="empty-state-actions">
                <a href="{{ route('courses.create') }}" class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create New Course
                </a>
            </div>
        </div>
    @else
        <div class="card-grid card-grid-3">
            @foreach ($courses as $course)
                <div class="course-card">
                    @if ($course->feature_image_path)
                        <img
                            src="{{ asset('storage/' . $course->feature_image_path) }}"
                            alt="{{ $course->title }}"
                            class="course-image"
                        >
                    @else
                        <div class="course-image-placeholder">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    @endif

                    <div class="course-card-body">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                            <h2>{{ $course->title }}</h2>
                            @php
                                $badgeClass = 'badge-gray';
                                if($course->level === 'beginner') $badgeClass = 'badge-beginner';
                                elseif($course->level === 'intermediate') $badgeClass = 'badge-intermediate';
                                elseif($course->level === 'advanced') $badgeClass = 'badge-advanced';
                            @endphp
                            <span class="badge {{ $badgeClass }}">
                                {{ ucfirst($course->level ?? 'N/A') }}
                            </span>
                        </div>

                        @if ($course->category)
                            <p class="text-sm" style="color: #4b5563; margin-bottom: 0.5rem;">{{ $course->category }}</p>
                        @endif

                        @if ($course->summary)
                            <p class="text-sm line-clamp-2" style="color: #374151; margin-bottom: 1rem;">{{ Str::limit($course->summary, 100) }}</p>
                        @endif

                        <div class="course-stats">
                            <div class="course-price">
                                @if ($course->price == 0)
                                    Free
                                @else
                                    ${{ number_format($course->price, 2) }}
                                @endif
                            </div>
                            <div class="text-sm" style="color: #6b7280;">
                                {{ $course->modules->count() }} module(s)
                            </div>
                        </div>

                        <div class="course-meta">
                            <span>{{ $course->modules->sum(fn($module) => $module->contents->count()) }} content items</span>
                            <span>{{ $course->created_at->format('M d, Y') }}</span>
                        </div>

                        <div class="course-info">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center;">
                                    @if ($course->modules->isNotEmpty())
                                        <span class="course-info-item">
                                            {{ $course->modules->count() }} Module(s)
                                        </span>
                                    @endif
                                    @if ($course->category)
                                        <span class="course-info-separator">•</span>
                                        <span class="course-info-category">{{ $course->category }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary btn-sm" style="margin-top: 0;">
                                    Edit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
