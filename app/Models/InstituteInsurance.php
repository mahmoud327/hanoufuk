<?php
namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;



class InstituteInsurance extends Model
{
    use HasTranslations;

    protected $fillable = ['institute_id', 'title', 'description', 'price', 'duration_weeks'];

    public $translatable = ['title', 'description'];

    public function institute()
    {
        return $this->belongsTo(Institute::class);
    }
}
