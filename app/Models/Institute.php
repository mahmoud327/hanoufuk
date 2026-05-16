<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Institute extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;

    public $translatable = ['name', 'about', 'about_country','offer_desc'];
    protected $guarded   = ['id'];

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

    // كل حاجة many-to-many
    public function housings()
    {
        return $this->belongsToMany(InstituteHousing::class, 'institute_housing_institute');
    }

    public function insurances()
    {
        return $this->belongsToMany(InstituteInsurance::class, 'institute_insurance_institute');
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
        return $this->belongsToMany(InstituteAirportPickup::class, 'institute_pickup_institute');
    }
       public function courses()
    {
        return $this->hasmany(InstituteCourse::class);
    }

}
