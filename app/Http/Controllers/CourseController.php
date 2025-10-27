<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::with(['modules.contents'])
            ->latest()
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request, CourseService $service): RedirectResponse
    {
        $course = $service->create($request->validated());

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function edit(Course $course): View
    {
        $course->load(['modules.contents']);
        
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, CourseService $service, Course $course): RedirectResponse
    {
        $service->update($course, $request->validated());

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }
}
