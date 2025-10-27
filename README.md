# Course Management System

A comprehensive course management web application built with Laravel 12, featuring unlimited modules and contents per course with full CRUD functionality.

## Features

### Course Management

-   Create, view, edit, and manage courses
-   Course fields: Title, Level, Category, Price, Summary
-   Upload feature video (MP4, MOV, AVI format, max 100MB)
-   Upload feature image (JPG, PNG, GIF, WEBP format, max 10MB)
-   Display pricing with free course support ($0 = free enrollment)
-   Course listing page with card-based layout

### Module System

-   Unlimited modules per course
-   Each module has a title
-   Collapsible/expandable module sections
-   Drag and organize modules

### Content System

-   Unlimited contents per module
-   Support for multiple content types:
    -   **Text**: Rich text content
    -   **Image**: Image file uploads
    -   **Video**: Video file uploads
    -   **Link**: External URLs
-   Collapsible/expandable content sections
-   Content-specific fields based on type
-   Dynamic form fields that appear based on content type

### Technical Features

-   **Backend**: Laravel 12+ with PHP 8.4+
-   **Frontend**: Plain CSS (no framework dependencies)
-   **JavaScript**: Vanilla JavaScript (no jQuery or Alpine.js)
-   **Database**: SQLite with proper relationships and cascading deletes
-   **Validation**: Client-side and server-side validation
-   **Security**: CSRF protection, input sanitization, file upload validation
-   **File Storage**: Organized file storage with automatic cleanup
-   **Performance**: Optimized with eager loading to prevent N+1 queries

## Screenshots

### Course List Page

![Course List](public/screenshots/course-list.png)

### Module Builder Interface

![Module Builder](public/screenshots/module-builder.png)

## Installation

1. Clone the repository
2. Install dependencies:
    ```bash
    composer install
    npm install
    ```
3. Set up environment:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
4. Configure database in `.env`
5. Run migrations:
    ```bash
    php artisan migrate
    ```
6. Link storage:
    ```bash
    php artisan storage:link
    ```
7. Build assets:
    ```bash
    npm run build
    ```

## Usage

### Creating a Course

1. Navigate to `/courses` or click "Create New Course"
2. Fill in course details (Title, Level, Category, Price, Summary)
3. Optional: Upload feature video and/or image
4. Add modules by clicking "Add Module +"
5. For each module, add contents by clicking "Add Content +"
6. Select content type (Text, Image, Video, Link)
7. Fill in appropriate fields based on content type
8. Click "Save Course" to store everything

### Editing a Course

1. Navigate to the courses list at `/courses`
2. Click "Edit" on any course card
3. Modify course details, modules, or contents
4. Use collapse buttons to minimize sections while working
5. Click "Update Course" to save changes

### Collapsible Sections

-   **Modules**: Click the module toggle button to collapse/expand module contents
-   **Contents**: Click the content toggle button to collapse/expand individual content fields
-   All sections start expanded by default
-   Arrow icons rotate when toggling

## Architecture

### Models

-   `Course`: Main course entity
-   `Module`: Belongs to Course, has many Contents
-   `Content`: Belongs to Module

### Database Structure

```
courses
├── id
├── title
├── summary
├── level (beginner|intermediate|advanced)
├── category
├── price
├── feature_video_path
├── feature_image_path
└── timestamps

modules
├── id
├── course_id (foreign key)
├── title
├── order
└── timestamps

contents
├── id
├── module_id (foreign key)
├── type (text|image|video|link)
├── title
├── content
├── file_path
├── url
├── order
└── timestamps
```

### File Organization

-   Backend validation: `app/Http/Requests/StoreCourseRequest.php` and `UpdateCourseRequest.php`
-   Business logic: `app/Services/CourseService.php`
-   Controllers: `app/Http/Controllers/CourseController.php`
-   Views: `resources/views/courses/`
-   Styles: `resources/css/app.css` (plain CSS)
-   JavaScript: Vanilla JS in Blade templates

## Development Guidelines

-   **PSR-12** code formatting
-   **declare(strict_types=1)** in all PHP files
-   **Final classes** for models, controllers, and services
-   **Readonly services** for business logic
-   **Form Request** classes for validation
-   **Database transactions** for data integrity
-   **Eager loading** to prevent N+1 queries

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
