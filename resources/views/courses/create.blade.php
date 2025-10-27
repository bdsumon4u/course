@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<div id="course-form" class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('courses.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-2 inline-block">
                ← Back to Courses
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Create a Course</h1>
        </div>
    </div>

    <form id="courseCreationForm" action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="bg-white shadow-sm rounded-lg p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Course Title <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('title') }}"
                    >
                </div>

                <div>
                    <label for="level" class="block text-sm font-medium text-gray-700 mb-2">
                        Level
                    </label>
                    <select
                        name="level"
                        id="level"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="">Choose...</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                        Category
                    </label>
                    <input
                        type="text"
                        name="category"
                        id="category"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('category') }}"
                    >
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        Course Price <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        name="price"
                        id="price"
                        step="0.01"
                        min="0"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{ old('price', '0') }}"
                    >
                    <p class="mt-1 text-sm text-gray-500">If the course price is $0, the user can enroll in this course for free; otherwise, the user needs to pay.</p>
                </div>
            </div>

            <div>
                <label for="summary" class="block text-sm font-medium text-gray-700 mb-2">
                    Course Summary
                </label>
                <textarea
                    name="summary"
                    id="summary"
                    rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >{{ old('summary') }}</textarea>
            </div>

            <div>
                <label for="feature_video" class="block text-sm font-medium text-gray-700 mb-2">
                    Feature Video
                </label>
                <input
                    type="file"
                    name="feature_video"
                    id="feature_video"
                    accept="video/mp4,video/mov,video/avi"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                <p class="mt-1 text-sm text-gray-500">Accepted formats: MP4, MOV, AVI (max 100MB)</p>
                <div id="videoPreview" class="mt-2 hidden">
                    <video id="videoPlayer" src="" controls class="max-w-md h-48 bg-gray-100 rounded"></video>
                </div>
            </div>

            <div>
                <label for="feature_image" class="block text-sm font-medium text-gray-700 mb-2">
                    Feature Image
                </label>
                <input
                    type="file"
                    name="feature_image"
                    id="feature_image"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                <p class="mt-1 text-sm text-gray-500">Accepted formats: JPG, PNG, GIF, WEBP (max 10MB)</p>
                <div id="imagePreview" class="mt-2 hidden">
                    <img id="imagePlayer" src="" alt="Preview" class="max-w-md h-48 object-cover rounded">
                </div>
            </div>
        </div>

        <div id="modulesContainer" class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Modules</h2>
                <button
                    type="button"
                    id="addModuleBtn"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Add Module +
                </button>
            </div>

            <div id="modulesList" class="space-y-4">
                <!-- Modules will be added here dynamically -->
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-6">
            <button
                type="button"
                id="cancelBtn"
                class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2"
            >
                Cancel
            </button>
            <button
                type="submit"
                class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            >
                Save Course
            </button>
        </div>
    </form>
</div>

<script>
let moduleCounter = 0;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Initialize with one module
    addModule();

    // Add module button
    document.getElementById('addModuleBtn').addEventListener('click', function() {
        addModule();
    });

    // Cancel button
    document.getElementById('cancelBtn').addEventListener('click', function() {
        window.history.back();
    });

    // Video preview
    document.getElementById('feature_video').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const videoPreview = document.getElementById('videoPreview');
            const videoPlayer = document.getElementById('videoPlayer');
            videoPlayer.src = URL.createObjectURL(file);
            videoPreview.classList.remove('hidden');
        }
    });

    // Image preview
    document.getElementById('feature_image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const imagePreview = document.getElementById('imagePreview');
            const imagePlayer = document.getElementById('imagePlayer');
            imagePlayer.src = URL.createObjectURL(file);
            imagePreview.classList.remove('hidden');
        }
    });
});

function addModule() {
    const modulesList = document.getElementById('modulesList');
    const moduleIndex = moduleCounter++;

    const moduleHtml = `
        <div class="module-item border border-gray-200 rounded-lg p-4 bg-gray-50" data-module-index="${moduleIndex}">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <label for="module_${moduleIndex}_title" class="block text-sm font-medium text-gray-700 mb-2">
                        Module Title <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="modules[${moduleIndex}][title]"
                        id="module_${moduleIndex}_title"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter module title"
                    >
                </div>
                <button
                    type="button"
                    class="ml-4 px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 remove-module-btn"
                >
                    Remove
                </button>
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-medium text-gray-900">Contents</h3>
                    <button
                        type="button"
                        class="px-3 py-1.5 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-sm add-content-btn"
                    >
                        Add Content +
                    </button>
                </div>

                <div class="contents-list space-y-3">
                    <!-- Contents will be added here dynamically -->
                </div>
            </div>
        </div>
    `;

    const moduleDiv = document.createElement('div');
    moduleDiv.innerHTML = moduleHtml.trim();
    const moduleElement = moduleDiv.firstChild;
    modulesList.appendChild(moduleElement);

    // Add remove module button listener
    moduleElement.querySelector('.remove-module-btn').addEventListener('click', function() {
        moduleElement.remove();
    });

    // Add content button listener
    moduleElement.querySelector('.add-content-btn').addEventListener('click', function() {
        addContent(moduleIndex, moduleElement.querySelector('.contents-list'));
    });
}

function addContent(moduleIndex, contentsContainer) {
    const contentIndex = contentsContainer.children.length;

    const contentHtml = `
        <div class="bg-white border border-gray-200 rounded-md p-3 content-item" data-content-index="${contentIndex}">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Content Type <span class="text-red-500">*</span>
                    </label>
                    <select
                        name="modules[${moduleIndex}][contents][${contentIndex}][type]"
                        required
                        class="content-type w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="text">Text</option>
                        <option value="image">Image</option>
                        <option value="video">Video</option>
                        <option value="link">Link</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Title
                    </label>
                    <input
                        type="text"
                        name="modules[${moduleIndex}][contents][${contentIndex}][title]"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter content title"
                    >
                </div>
            </div>

            <div class="text-content mt-3 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Content
                </label>
                <textarea
                    name="modules[${moduleIndex}][contents][${contentIndex}][content]"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                ></textarea>
            </div>

            <div class="file-content mt-3 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    File
                </label>
                <input
                    type="file"
                    name="modules[${moduleIndex}][contents][${contentIndex}][file]"
                    class="file-input w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div class="url-content mt-3 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    URL
                </label>
                <input
                    type="url"
                    name="modules[${moduleIndex}][contents][${contentIndex}][url]"
                    placeholder="https://example.com"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div class="mt-3 flex justify-end">
                <button
                    type="button"
                    class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 text-sm remove-content-btn"
                >
                    Remove Content
                </button>
            </div>
        </div>
    `;

    const contentDiv = document.createElement('div');
    contentDiv.innerHTML = contentHtml.trim();
    const contentElement = contentDiv.firstChild;
    contentsContainer.appendChild(contentElement);

    // Add remove content button listener
    contentElement.querySelector('.remove-content-btn').addEventListener('click', function() {
        contentElement.remove();
    });

    // Add content type change listener
    const contentTypeSelect = contentElement.querySelector('.content-type');
    contentTypeSelect.addEventListener('change', function() {
        updateContentFields(contentElement, this.value);
    });

    // Set accept attribute for file input
    setFileAccept(contentElement);

    updateContentFields(contentElement, contentTypeSelect.value);
}

function updateContentFields(contentElement, type) {
    const textContent = contentElement.querySelector('.text-content');
    const fileContent = contentElement.querySelector('.file-content');
    const urlContent = contentElement.querySelector('.url-content');

    // Hide all fields
    textContent.classList.add('hidden');
    fileContent.classList.add('hidden');
    urlContent.classList.add('hidden');

    // Show relevant fields based on type
    if (type === 'text') {
        textContent.classList.remove('hidden');
    } else if (type === 'image' || type === 'video') {
        fileContent.classList.remove('hidden');
    } else if (type === 'link') {
        urlContent.classList.remove('hidden');
    }
}

function setFileAccept(contentElement) {
    const typeSelect = contentElement.querySelector('.content-type');
    const fileInput = contentElement.querySelector('.file-input');

    if (fileInput) {
        typeSelect.addEventListener('change', function() {
            const type = this.value;
            if (type === 'image') {
                fileInput.setAttribute('accept', 'image/jpeg,image/png,image/gif,image/webp');
            } else if (type === 'video') {
                fileInput.setAttribute('accept', 'video/mp4,video/mov,video/avi');
            }
        });
    }
}
</script>
@endsection

