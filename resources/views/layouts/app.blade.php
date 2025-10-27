<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="min-h-screen">
        <nav>
            <div class="nav-container">
                <div class="flex items-center">
                    <div class="nav-links">
                        <a href="{{ route('courses.index') }}" class="nav-logo">Course Management</a>
                        <a href="{{ route('courses.index') }}">Courses</a>
                        <a href="{{ route('courses.create') }}">Create Course</a>
                    </div>
                </div>
                <a href="{{ route('courses.create') }}" class="nav-button">
                    <span class="desktop-only">Create New Course</span>
                    <span class="mobile-only">Create</span>
                </a>
            </div>
        </nav>

        <main>
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>

