<?php
namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class TripItem extends Model implements HasMedia
{
    use InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'trip_category_id','title','description','days_from','days_to','month','price','status','tagline'
    ];

    public $translatable = ['title','description','tagline'];

    public function category()
    {
        return $this->belongsTo(TripCategory::class,'trip_category_id ');
    }
    
        public function trips()
    {
        return $this->belongsToMany(Trip::class, 'trip_item_trip', 'trip_item_id', 'trip_id');
    }


public function getImageAttribute()
{
    return $this->hasMedia('trip_item')
        ? $this->getFirstMedia('trip_item')->getUrl()
        : asset('default.jpg');
}

    /*
     * 📌 Getter للحصول على عنوان الصورة
     */
    public function getImageTitleAttribute()
    {
        return optional($this->getFirstMedia('trip_item'))->getCustomProperty('title');
    }

}
