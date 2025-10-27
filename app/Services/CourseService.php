<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Content;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


readonly final class CourseService
{
    public function create(array $data): Course
    {
        DB::beginTransaction();

        try {
            // Handle feature video and image uploads
            $featureVideoPath = null;
            $featureImagePath = null;

            if (isset($data['feature_video']) && $data['feature_video'] instanceof UploadedFile) {
                $featureVideoPath = $this->storeFile($data['feature_video'], 'courses/videos');
            }

            if (isset($data['feature_image']) && $data['feature_image'] instanceof UploadedFile) {
                $featureImagePath = $this->storeFile($data['feature_image'], 'courses/images');
            }

            // Create course
            $course = Course::create([
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'level' => $data['level'] ?? null,
                'category' => $data['category'] ?? null,
                'price' => $data['price'],
                'feature_video_path' => $featureVideoPath,
                'feature_image_path' => $featureImagePath,
            ]);

            // Create modules
            if (isset($data['modules'])) {
                $this->createModules($course, $data['modules']);
            }

            DB::commit();

            return $course;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function createModules(Course $course, array $modules): void
    {
        foreach ($modules as $index => $moduleData) {
            $module = Module::create([
                'course_id' => $course->id,
                'title' => $moduleData['title'],
                'order' => $index,
            ]);

            // Create contents for this module
            if (isset($moduleData['contents'])) {
                $this->createContents($module, $moduleData['contents']);
            }
        }
    }

    private function createContents(Module $module, array $contents): void
    {
        foreach ($contents as $index => $contentData) {
            $filePath = null;

            if (isset($contentData['file']) && $contentData['file'] instanceof UploadedFile) {
                $filePath = $this->storeFile($contentData['file'], 'courses/contents');
            }

            Content::create([
                'module_id' => $module->id,
                'type' => $contentData['type'],
                'title' => $contentData['title'] ?? null,
                'content' => $contentData['content'] ?? null,
                'file_path' => $filePath,
                'url' => $contentData['url'] ?? null,
                'order' => $index,
            ]);
        }
    }

    public function update(Course $course, array $data): Course
    {
        DB::beginTransaction();

        try {
            // Handle feature video and image uploads
            if (isset($data['feature_video']) && $data['feature_video'] instanceof UploadedFile) {
                // Delete old video if exists
                if ($course->feature_video_path) {
                    Storage::disk('public')->delete($course->feature_video_path);
                }
                $data['feature_video_path'] = $this->storeFile($data['feature_video'], 'courses/videos');
            }

            if (isset($data['feature_image']) && $data['feature_image'] instanceof UploadedFile) {
                // Delete old image if exists
                if ($course->feature_image_path) {
                    Storage::disk('public')->delete($course->feature_image_path);
                }
                $data['feature_image_path'] = $this->storeFile($data['feature_image'], 'courses/images');
            }

            // Update course
            $course->update([
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'level' => $data['level'] ?? null,
                'category' => $data['category'] ?? null,
                'price' => $data['price'],
                'feature_video_path' => $data['feature_video_path'] ?? $course->feature_video_path,
                'feature_image_path' => $data['feature_image_path'] ?? $course->feature_image_path,
            ]);

            // Delete existing modules and contents
            $course->modules()->delete();

            // Create modules
            if (isset($data['modules'])) {
                $this->createModules($course, $data['modules']);
            }

            DB::commit();

            return $course;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function storeFile(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }
}

