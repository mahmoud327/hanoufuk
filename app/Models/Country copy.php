<?php

namespace App\Models\Core;

use App\Models\Core\Dhl\DhlCity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Translatable\HasTranslations;
class Country extends Model
{
    use HasFactory;
    use HasTranslations;
    //protected $table = "dhl_countries";
    protected $guarded = ['id'];
    public $translatable = ['name','country_ar'];
    use LogsActivity;
    public function states()
    {
        return $this->hasMany(State::class,'country_id');
    }
    public function dhlCities()
    {
        return $this->hasMany(DhlCity::class,'country_id');
    }
    public function users(): HasMany
    {
        return $this->hasMany(User::class,'country_id');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logAll();

    }
}
