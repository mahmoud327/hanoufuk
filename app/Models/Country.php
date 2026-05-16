<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Country extends Model implements HasMedia

{
    use HasFactory;
    use InteractsWithMedia;

    protected $guarded = ['id'];
    use HasTranslations;
    public $translatable = ['name'];


    public function getImageAttribute()
{
    if (($images = $this->getMedia('countries'))->count()) {
        return asset(optional($this->getFirstMedia('countries'))->getUrl());
    }

    return asset('logo.jpeg');
}


}
