<?php
namespace App\Models;

use App\Models\Accreditation;
use App\Models\Course;
use App\Models\Feature;
use App\Models\Institute;
use App\Models\InstituteHousing;
use Spatie\MediaLibrary\HasMedia;

use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;



class InstituteOffer extends Model implements HasMedia
{
        use HasTranslations, InteractsWithMedia;

public function institute()
{
    return $this->belongsTo(Institute::class);
}

    public function housings()
    {
        return $this->hasMany(InstituteHousing::class);
    }

public function courses()
{
    return $this->belongsToMany(
        InstituteCourse::class,
        'institute_offer_courses',
        'institute_offer_id',   // FK للعرض
        'course_id'             // FK للكورس (اسم العمود الحقيقي)
    );
}

public function features()
{
    return $this->belongsToMany(
        Feature::class,
        'institute_offer_feature'
    );
}
}
