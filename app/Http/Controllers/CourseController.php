<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Services\CourseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class CourseController extends Controller
{
    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request, CourseService $service): RedirectResponse
    {
        $course = $service->create($request->validated());

        return redirect()->route('courses.create')
            ->with('success', 'Course created successfully!');
    }
}
