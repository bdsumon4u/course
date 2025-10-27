@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div id="course-form" class="space-y-6">
    <div class="flex-between items-center">
        <div>
            <a href="{{ route('courses.index') }}" class="back-link">
                ← Back to Courses
            </a>
            <h1>Edit Course</h1>
        </div>
    </div>

    <form id="courseCreationForm" action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="form-grid form-grid-2">
                <div class="form-group">
                    <label for="title" class="form-label">
                        Course Title <span class="text-red">*</span>
                    </label>
                    <input type="text" name="title" id="title" required class="form-input" value="{{ old('title', $course->title) }}">
                </div>

                <div class="form-group">
                    <label for="level" class="form-label">Level</label>
                    <select name="level" id="level" class="form-select">
                        <option value="">Choose...</option>
                        <option value="beginner" {{ old('level', $course->level) === 'beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="intermediate" {{ old('level', $course->level) === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="advanced" {{ old('level', $course->level) === 'advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                </div>
            </div>

            <div class="form-grid form-grid-2">
                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" name="category" id="category" class="form-input" value="{{ old('category', $course->category) }}">
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">
                        Course Price <span class="text-red">*</span>
                    </label>
                    <input type="number" name="price" id="price" step="0.01" min="0" required class="form-input" value="{{ old('price', $course->price) }}">
                    <p class="text-sm" style="color: #6b7280; margin-top: 0.25rem;">If the course price is $0, the user can enroll in this course for free; otherwise, the user needs to pay.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="summary" class="form-label">Course Summary</label>
                <textarea name="summary" id="summary" rows="4" class="form-textarea">{{ old('summary', $course->summary) }}</textarea>
            </div>

            <div class="form-group">
                <label for="feature_video" class="form-label">Feature Video</label>
                <input type="file" name="feature_video" id="feature_video" accept="video/mp4,video/mov,video/avi" class="form-input">
                <p class="text-sm" style="color: #6b7280; margin-top: 0.25rem;">Accepted formats: MP4, MOV, AVI (max 100MB)</p>
                <div id="videoPreview" class="preview-container hidden">
                    <video id="videoPlayer" src="" controls class="preview-video"></video>
                </div>
            </div>

            <div class="form-group">
                <label for="feature_image" class="form-label">Feature Image</label>
                <input type="file" name="feature_image" id="feature_image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-input">
                <p class="text-sm" style="color: #6b7280; margin-top: 0.25rem;">Accepted formats: JPG, PNG, GIF, WEBP (max 10MB)</p>
                <div id="imagePreview" class="preview-container hidden">
                    <img id="imagePlayer" src="" alt="Preview" class="preview-image">
                </div>
            </div>
        </div>

        <div id="modulesContainer" class="card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                <h2>Modules</h2>
                <button type="button" id="addModuleBtn" class="btn btn-primary">
                    Add Module +
                </button>
            </div>

            <div id="modulesList" class="space-y-4">
                <!-- Modules will be added here dynamically -->
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem;">
            <button type="button" id="cancelBtn" class="btn btn-secondary">
                Cancel
            </button>
            <button type="submit" class="btn btn-success">
                Update Course
            </button>
        </div>
    </form>
</div>

<style>
    #modulesList .space-y-4 > * {
        margin-top: 1rem;
    }
</style>

<script>
let moduleCounter = 0;

// Escape HTML special characters
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Load existing modules
    @foreach($course->modules as $module)
        addModuleWithData({{ $loop->index }}, @json($module->title), @json($module->contents));
    @endforeach
    
    // If no modules exist, add one empty module
    if ({{ $course->modules->count() }} === 0) {
        addModule();
    }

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
    @if($course->feature_image_path)
    document.getElementById('imagePreview').classList.remove('hidden');
    document.getElementById('imagePlayer').src = '{{ asset("storage/{$course->feature_image_path}") }}';
    @endif
    
    document.getElementById('feature_image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const imagePreview = document.getElementById('imagePreview');
            const imagePlayer = document.getElementById('imagePlayer');
            imagePlayer.src = URL.createObjectURL(file);
            imagePreview.classList.remove('hidden');
        }
    });
    
    @if($course->feature_video_path)
    document.getElementById('videoPreview').classList.remove('hidden');
    document.getElementById('videoPlayer').src = '{{ asset("storage/{$course->feature_video_path}") }}';
    @endif
});

function addModuleWithData(moduleIndex, moduleTitle, contents) {
    const modulesList = document.getElementById('modulesList');
    moduleCounter = Math.max(moduleCounter, moduleIndex + 1);
    
    const moduleHtml = `
        <div class="module-item" data-module-index="${moduleIndex}">
            <div style="display: flex; align-items: start; justify-content: space-between; margin-bottom: 1rem;">
                <div style="flex: 1;">
                    <button type="button" class="toggle-btn module-toggle-btn">
                        <span class="toggle-icon">▼</span>
                        <span>Module ${moduleIndex + 1}</span>
                    </button>
                    <label for="module_${moduleIndex}_title" class="form-label" style="display: block; margin-top: 0.5rem;">
                        Module Title <span class="text-red">*</span>
                    </label>
                    <input
                        type="text"
                        name="modules[${moduleIndex}][title]"
                        id="module_${moduleIndex}_title"
                        required
                        class="form-input"
                        placeholder="Enter module title"
                        value="${moduleTitle}"
                    >
                </div>
                <button
                    type="button"
                    class="btn btn-danger remove-module-btn"
                    style="margin-left: 1rem;"
                >
                    Remove
                </button>
            </div>

            <div class="module-content collapsible expanded">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                    <h3>Contents</h3>
                    <button
                        type="button"
                        class="btn btn-success btn-sm add-content-btn"
                    >
                        Add Content +
                    </button>
                </div>

                <div class="contents-list space-y-3" style="display: flex; flex-direction: column; gap: 0.75rem;">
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
    
    // Add toggle module button listener
    const toggleBtn = moduleElement.querySelector('.module-toggle-btn');
    const moduleContent = moduleElement.querySelector('.module-content');
    const toggleIcon = toggleBtn.querySelector('.toggle-icon');
    
    toggleBtn.addEventListener('click', function() {
        if (moduleContent.classList.contains('expanded')) {
            moduleContent.classList.remove('expanded');
            moduleContent.classList.add('collapsed');
            toggleIcon.classList.add('rotated');
        } else {
            moduleContent.classList.remove('collapsed');
            moduleContent.classList.add('expanded');
            toggleIcon.classList.remove('rotated');
        }
    });
    
    // Add content button listener
    moduleElement.querySelector('.add-content-btn').addEventListener('click', function() {
        addContent(moduleIndex, moduleElement.querySelector('.contents-list'));
    });
    
    // Add existing contents
    contents.forEach((content, contentIndex) => {
        addContentWithData(moduleIndex, contentIndex, content, moduleElement.querySelector('.contents-list'));
    });
}

function addModule() {
    const modulesList = document.getElementById('modulesList');
    const moduleIndex = moduleCounter++;

    const moduleHtml = `
        <div class="module-item" data-module-index="${moduleIndex}">
            <div style="display: flex; align-items: start; justify-content: space-between; margin-bottom: 1rem;">
                <div style="flex: 1;">
                    <button type="button" class="toggle-btn module-toggle-btn">
                        <span class="toggle-icon">▼</span>
                        <span>Module ${moduleIndex + 1}</span>
                    </button>
                    <label for="module_${moduleIndex}_title" class="form-label" style="display: block; margin-top: 0.5rem;">
                        Module Title <span class="text-red">*</span>
                    </label>
                    <input
                        type="text"
                        name="modules[${moduleIndex}][title]"
                        id="module_${moduleIndex}_title"
                        required
                        class="form-input"
                        placeholder="Enter module title"
                    >
                </div>
                <button
                    type="button"
                    class="btn btn-danger remove-module-btn"
                    style="margin-left: 1rem;"
                >
                    Remove
                </button>
            </div>

            <div class="module-content collapsible expanded">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                    <h3>Contents</h3>
                    <button
                        type="button"
                        class="btn btn-success btn-sm add-content-btn"
                    >
                        Add Content +
                    </button>
                </div>

                <div class="contents-list space-y-3" style="display: flex; flex-direction: column; gap: 0.75rem;">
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
    
    // Add toggle module button listener
    const toggleBtn = moduleElement.querySelector('.module-toggle-btn');
    const moduleContent = moduleElement.querySelector('.module-content');
    const toggleIcon = toggleBtn.querySelector('.toggle-icon');
    
    toggleBtn.addEventListener('click', function() {
        if (moduleContent.classList.contains('expanded')) {
            moduleContent.classList.remove('expanded');
            moduleContent.classList.add('collapsed');
            toggleIcon.classList.add('rotated');
        } else {
            moduleContent.classList.remove('collapsed');
            moduleContent.classList.add('expanded');
            toggleIcon.classList.remove('rotated');
        }
    });
    
    // Add content button listener
    moduleElement.querySelector('.add-content-btn').addEventListener('click', function() {
        addContent(moduleIndex, moduleElement.querySelector('.contents-list'));
    });
}

function addContent(moduleIndex, contentsContainer, specificContentIndex = null) {
    const contentIndex = specificContentIndex !== null ? specificContentIndex : contentsContainer.children.length;

    const contentHtml = `
        <div class="content-item" data-content-index="${contentIndex}">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                <button type="button" class="toggle-btn content-toggle-btn">
                    <span class="toggle-icon">▼</span>
                    <span>Content ${contentIndex + 1}</span>
                </button>
                <button
                    type="button"
                    class="btn btn-danger btn-sm remove-content-btn"
                >
                    Remove Content
                </button>
            </div>
            
            <div class="content-body collapsible expanded">
                <div class="form-grid form-grid-2">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">
                            Content Type <span class="text-red">*</span>
                        </label>
                        <select
                            name="modules[${moduleIndex}][contents][${contentIndex}][type]"
                            required
                            class="content-type form-select"
                        >
                            <option value="text">Text</option>
                            <option value="image">Image</option>
                            <option value="video">Video</option>
                            <option value="link">Link</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Title</label>
                        <input
                            type="text"
                            name="modules[${moduleIndex}][contents][${contentIndex}][title]"
                            class="form-input"
                            placeholder="Enter content title"
                        >
                    </div>
                </div>

                <div class="text-content content-fields" style="display: none;">
                <label class="form-label">Content</label>
                <textarea
                    name="modules[${moduleIndex}][contents][${contentIndex}][content]"
                    rows="3"
                    class="form-textarea"
                ></textarea>
            </div>

            <div class="file-content content-fields" style="display: none;">
                <label class="form-label">File</label>
                <input
                    type="file"
                    name="modules[${moduleIndex}][contents][${contentIndex}][file]"
                    class="file-input form-input"
                >
            </div>

            <div class="url-content content-fields" style="display: none;">
                <label class="form-label">URL</label>
                <input
                    type="url"
                    name="modules[${moduleIndex}][contents][${contentIndex}][url]"
                    placeholder="https://example.com"
                    class="form-input"
                >
            </div>

                </div>
                </div>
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
    
    // Add toggle content button listener
    const toggleContentBtn = contentElement.querySelector('.content-toggle-btn');
    const contentBody = contentElement.querySelector('.content-body');
    const toggleContentIcon = toggleContentBtn.querySelector('.toggle-icon');
    
    toggleContentBtn.addEventListener('click', function() {
        if (contentBody.classList.contains('expanded')) {
            contentBody.classList.remove('expanded');
            contentBody.classList.add('collapsed');
            toggleContentIcon.classList.add('rotated');
        } else {
            contentBody.classList.remove('collapsed');
            contentBody.classList.add('expanded');
            toggleContentIcon.classList.remove('rotated');
        }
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

function addContentWithData(moduleIndex, contentIndex, contentData, contentsContainer) {
    const title = escapeHtml(contentData.title || '');
    const content = escapeHtml(contentData.content || '');
    const url = escapeHtml(contentData.url || '');
    
    const contentHtml = `
        <div class="content-item" data-content-index="${contentIndex}">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                <button type="button" class="toggle-btn content-toggle-btn">
                    <span class="toggle-icon">▼</span>
                    <span>Content ${contentIndex + 1}</span>
                </button>
                <button
                    type="button"
                    class="btn btn-danger btn-sm remove-content-btn"
                >
                    Remove Content
                </button>
            </div>
            
            <div class="content-body collapsible expanded">
                <div class="form-grid form-grid-2">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">
                            Content Type <span class="text-red">*</span>
                        </label>
                        <select
                            name="modules[${moduleIndex}][contents][${contentIndex}][type]"
                            required
                            class="content-type form-select"
                        >
                            <option value="text" ${contentData.type === 'text' ? 'selected' : ''}>Text</option>
                            <option value="image" ${contentData.type === 'image' ? 'selected' : ''}>Image</option>
                            <option value="video" ${contentData.type === 'video' ? 'selected' : ''}>Video</option>
                            <option value="link" ${contentData.type === 'link' ? 'selected' : ''}>Link</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Title</label>
                        <input
                            type="text"
                            name="modules[${moduleIndex}][contents][${contentIndex}][title]"
                            class="form-input"
                            placeholder="Enter content title"
                            value="${title}"
                        >
                    </div>
                </div>

            <div class="text-content content-fields" style="display: ${contentData.type === 'text' ? 'block' : 'none'};">
                <label class="form-label">Content</label>
                <textarea
                    name="modules[${moduleIndex}][contents][${contentIndex}][content]"
                    rows="3"
                    class="form-textarea"
                >${content}</textarea>
            </div>

            <div class="file-content content-fields" style="display: ${(contentData.type === 'image' || contentData.type === 'video') ? 'block' : 'none'};">
                <label class="form-label">File</label>
                <input
                    type="file"
                    name="modules[${moduleIndex}][contents][${contentIndex}][file]"
                    class="file-input form-input"
                >
            </div>

            <div class="url-content content-fields" style="display: ${contentData.type === 'link' ? 'block' : 'none'};">
                <label class="form-label">URL</label>
                <input
                    type="url"
                    name="modules[${moduleIndex}][contents][${contentIndex}][url]"
                    placeholder="https://example.com"
                    class="form-input"
                    value="${url}"
                >
                </div>
                </div>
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
    
    // Add toggle content button listener
    const toggleContentBtn = contentElement.querySelector('.content-toggle-btn');
    const contentBody = contentElement.querySelector('.content-body');
    const toggleContentIcon = toggleContentBtn.querySelector('.toggle-icon');
    
    toggleContentBtn.addEventListener('click', function() {
        if (contentBody.classList.contains('expanded')) {
            contentBody.classList.remove('expanded');
            contentBody.classList.add('collapsed');
            toggleContentIcon.classList.add('rotated');
        } else {
            contentBody.classList.remove('collapsed');
            contentBody.classList.add('expanded');
            toggleContentIcon.classList.remove('rotated');
        }
    });
    
    // Add content type change listener
    const contentTypeSelect = contentElement.querySelector('.content-type');
    contentTypeSelect.addEventListener('change', function() {
        updateContentFields(contentElement, this.value);
    });
    
    // Set accept attribute for file input
    setFileAccept(contentElement);
    
    return contentElement;
}

function updateContentFields(contentElement, type) {
    const textContent = contentElement.querySelector('.text-content');
    const fileContent = contentElement.querySelector('.file-content');
    const urlContent = contentElement.querySelector('.url-content');

    // Hide all fields
    textContent.style.display = 'none';
    fileContent.style.display = 'none';
    urlContent.style.display = 'none';

    // Show relevant fields based on type
    if (type === 'text') {
        textContent.style.display = 'block';
    } else if (type === 'image' || type === 'video') {
        fileContent.style.display = 'block';
    } else if (type === 'link') {
        urlContent.style.display = 'block';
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
