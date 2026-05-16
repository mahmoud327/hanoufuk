<?php
namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class TripCategory extends Model implements HasMedia
{
    use InteractsWithMedia, HasTranslations;

    protected $fillable = ['trip_id','name','slug','description'];

    public $translatable = ['name','description'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function items()
    {
        return $this->hasMany(TripItem::class);
    }

        public function getImageAttribute()
    {
        if ($this->hasMedia('trip_category')) {
            return $this->getFirstMedia('trip_category')->getUrl('optimized');
        }
        return asset('default.jpg');
    }
    
}
