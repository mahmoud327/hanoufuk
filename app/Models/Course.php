<?php
namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Course extends Model implements HasMedia
{
    use InteractsWithMedia, HasTranslations;

    protected $guarded = ['id'];

    public $translatable = ['title'];


        public function getImageAttribute()
    {
        if ($this->hasMedia('courses')) {
            return $this->getFirstMedia('courses')->getUrl();
        }
        return asset('default.jpg');
    }

    /*
     * 📌 Accessor للحصول على عنوان الصورة
     */

}


