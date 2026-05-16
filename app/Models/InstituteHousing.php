<?php
namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;


class InstituteHousing extends Model
{
    use HasTranslations;

    protected $fillable = ['institute_id', 'title', 'description', 'price', 'duration_weeks', 'features'];

    public $translatable = ['title', 'description'];

    protected $casts = ['features' => 'array'];

    public function institute()
    {
        return $this->belongsTo(Institute::class);
    }
}
