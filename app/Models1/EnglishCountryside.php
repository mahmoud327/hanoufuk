<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class EnglishCountryside extends Model implements HasMedia
{
    use InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'name',
        'category_id',
    ];

    public $translatable = [
        'name',
    ];

    // علاقة مع التصنيفات
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // لتسجيل الصورة (Media Library)
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('countryside_image')->singleFile();
    }
}
