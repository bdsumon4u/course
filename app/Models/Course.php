<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Course extends Model
{
    protected $fillable = [
        'title',
        'summary',
        'level',
        'category',
        'price',
        'feature_video_path',
        'feature_image_path',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }
}
