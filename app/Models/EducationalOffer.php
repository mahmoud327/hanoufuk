<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class EducationalOffer extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;

    protected $fillable = ['title', 'description', 'price', 'discount', 'is_new'];
    public $translatable = ['title', 'description'];

    public function getImageUrlAttribute()
    {
        return $this->getFirstMediaUrl('image');
    }
}
