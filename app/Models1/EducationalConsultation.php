<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class EducationalConsultation extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;

    protected $fillable = ['title', 'description', 'specialist_name', 'specialist_job_title', 'is_free'];
    public $translatable = ['title', 'description'];

    public function getImageUrlAttribute()
    {
        return $this->getFirstMediaUrl('image');
    }
}
