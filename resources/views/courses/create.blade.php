@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<div x-data="courseForm()" class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">Create a Course</h1>
    </div>

    <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" @submit.prevent="submitForm">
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
                    @change="handleVideoChange"
                >
                <p class="mt-1 text-sm text-gray-500">Accepted formats: MP4, MOV, AVI (max 100MB)</p>
                <div x-show="videoPreview" class="mt-2">
                    <video x-bind:src="videoPreview" controls class="max-w-md h-48 bg-gray-100 rounded"></video>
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
                    @change="handleImageChange"
                >
                <p class="mt-1 text-sm text-gray-500">Accepted formats: JPG, PNG, GIF, WEBP (max 10MB)</p>
                <div x-show="imagePreview" class="mt-2">
                    <img x-bind:src="imagePreview" alt="Preview" class="max-w-md h-48 object-cover rounded">
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Modules</h2>
                <button 
                    type="button"
                    @click="addModule"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Add Module +
                </button>
            </div>

            <div class="space-y-4" x-show="modules.length > 0">
                <template x-for="(module, moduleIndex) in modules" :key="moduleIndex">
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <label :for="`module_${moduleIndex}_title`" class="block text-sm font-medium text-gray-700 mb-2">
                                    Module Title <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    :name="`modules[${moduleIndex}][title]`"
                                    :id="`module_${moduleIndex}_title`"
                                    x-model="module.title"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter module title"
                                >
                            </div>
                            <button 
                                type="button"
                                @click="removeModule(moduleIndex)"
                                class="ml-4 px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                Remove
                            </button>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-medium text-gray-900">Contents</h3>
                                <button 
                                    type="button"
                                    @click="addContentToModule(moduleIndex)"
                                    class="px-3 py-1.5 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-sm"
                                >
                                    Add Content +
                                </button>
                            </div>

                            <div class="space-y-3" x-show="module.contents.length > 0">
                                <template x-for="(content, contentIndex) in module.contents" :key="contentIndex">
                                    <div class="bg-white border border-gray-200 rounded-md p-3">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label :for="`content_${moduleIndex}_${contentIndex}_type`" class="block text-sm font-medium text-gray-700 mb-1">
                                                    Content Type <span class="text-red-500">*</span>
                                                </label>
                                                <select 
                                                    :name="`modules[${moduleIndex}][contents][${contentIndex}][type]`"
                                                    :id="`content_${moduleIndex}_${contentIndex}_type`"
                                                    x-model="content.type"
                                                    @change="updateContentFields(moduleIndex, contentIndex)"
                                                    required
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                >
                                                    <option value="text">Text</option>
                                                    <option value="image">Image</option>
                                                    <option value="video">Video</option>
                                                    <option value="link">Link</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label :for="`content_${moduleIndex}_${contentIndex}_title`" class="block text-sm font-medium text-gray-700 mb-1">
                                                    Title
                                                </label>
                                                <input 
                                                    type="text" 
                                                    :name="`modules[${moduleIndex}][contents][${contentIndex}][title]`"
                                                    :id="`content_${moduleIndex}_${contentIndex}_title`"
                                                    x-model="content.title"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                    placeholder="Enter content title"
                                                >
                                            </div>
                                        </div>

                                        <div x-show="content.type === 'text'" class="mt-3">
                                            <label :for="`content_${moduleIndex}_${contentIndex}_content`" class="block text-sm font-medium text-gray-700 mb-1">
                                                Content
                                            </label>
                                            <textarea 
                                                :name="`modules[${moduleIndex}][contents][${contentIndex}][content]`"
                                                :id="`content_${moduleIndex}_${contentIndex}_content`"
                                                x-model="content.content"
                                                rows="3"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            ></textarea>
                                        </div>

                                        <div x-show="content.type === 'image' || content.type === 'video'" class="mt-3">
                                            <label :for="`content_${moduleIndex}_${contentIndex}_file`" class="block text-sm font-medium text-gray-700 mb-1">
                                                File
                                            </label>
                                            <input 
                                                type="file" 
                                                :name="`modules[${moduleIndex}][contents][${contentIndex}][file]`"
                                                :id="`content_${moduleIndex}_${contentIndex}_file`"
                                                :accept="content.type === 'image' ? 'image/jpeg,image/png,image/gif,image/webp' : 'video/mp4,video/mov,video/avi'"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            >
                                        </div>

                                        <div x-show="content.type === 'link'" class="mt-3">
                                            <label :for="`content_${moduleIndex}_${contentIndex}_url`" class="block text-sm font-medium text-gray-700 mb-1">
                                                URL
                                            </label>
                                            <input 
                                                type="url" 
                                                :name="`modules[${moduleIndex}][contents][${contentIndex}][url]`"
                                                :id="`content_${moduleIndex}_${contentIndex}_url`"
                                                x-model="content.url"
                                                placeholder="https://example.com"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            >
                                        </div>

                                        <div class="mt-3 flex justify-end">
                                            <button 
                                                type="button"
                                                @click="removeContentFromModule(moduleIndex, contentIndex)"
                                                class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 text-sm"
                                            >
                                                Remove Content
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-6">
            <button 
                type="button"
                @click="window.history.back()"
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
function courseForm() {
    return {
        modules: [],
        videoPreview: null,
        imagePreview: null,

        init() {
            if (this.modules.length === 0) {
                this.addModule();
            }
        },

        addModule() {
            this.modules.push({
                title: '',
                contents: []
            });
        },

        removeModule(index) {
            this.modules.splice(index, 1);
        },

        addContentToModule(moduleIndex) {
            this.modules[moduleIndex].contents.push({
                type: 'text',
                title: '',
                content: '',
                file: null,
                url: ''
            });
        },

        removeContentFromModule(moduleIndex, contentIndex) {
            this.modules[moduleIndex].contents.splice(contentIndex, 1);
        },

        handleVideoChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.videoPreview = URL.createObjectURL(file);
            }
        },

        handleImageChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.imagePreview = URL.createObjectURL(file);
            }
        },

        submitForm() {
            document.querySelector('form').submit();
        }
    }
}
</script>
@endsection

