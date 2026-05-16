<?php
namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model implements HasMedia
{
    use InteractsWithMedia, HasTranslations;

    protected $fillable = ['name','slug','description','country'];

    public $translatable = ['name','description'];

    public function categories()
    {
        return $this->hasMany(TripCategory::class);
    }
public function getImageAttribute()
{
    if ($this->hasMedia('trip')) {
        return $this->getFirstMedia('trip')->getUrl(); // هيرجع رابط مباشر
    }
    return asset('default.jpg'); // لو مفيش صورة
}


    /*
     * 📌 Accessor للحصول على عنوان الصورة
     */
    public function getImageTitleAttribute()
    {
        return optional($this->getFirstMedia('trip'))->getCustomProperty('title');
    }
    
}


