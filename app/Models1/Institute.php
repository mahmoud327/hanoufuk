<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Institute extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;

    public $translatable = ['name', 'about', 'about_country'];

    public function courses()
    {
        return $this->hasMany(InstituteCourse::class);
    }
    public function offers()
{
    return $this->hasMany(InstituteOffer::class);
}

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
        public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
        public function city()
    {
        return $this->belongsTo(City::class);
    }
    public function housings()
    {
        return $this->hasMany(InstituteHousing::class);
    }

    public function insurances()
    {
        return $this->hasMany(InstituteInsurance::class);
    }

    public function accreditations()
    {
        return $this->belongsToMany(Accreditation::class);
    }

    public function features()
    {
        return $this->belongsToMany(Feature::class);
    }

    public function airportPickups()
    {
        return $this->hasMany(InstituteAirportPickup::class);
    }

}
