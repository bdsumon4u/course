<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

final class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'level' => ['nullable', 'string', 'in:beginner,intermediate,advanced'],
            'category' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'feature_video' => ['nullable', File::types(['mp4', 'mov', 'avi'])->max(102400)],
            'feature_image' => ['nullable', File::types(['jpg', 'jpeg', 'png', 'gif', 'webp'])->max(10240)],
            'modules' => ['required', 'array', 'min:1'],
            'modules.*.title' => ['required', 'string', 'max:255'],
            'modules.*.contents' => ['required', 'array'],
            'modules.*.contents.*.type' => ['required', 'string', 'in:text,image,video,link'],
            'modules.*.contents.*.title' => ['nullable', 'string', 'max:255'],
            'modules.*.contents.*.content' => ['nullable', 'string'],
            'modules.*.contents.*.file' => ['nullable', 'file'],
            'modules.*.contents.*.url' => ['nullable', 'url'],
        ];
    }
}
