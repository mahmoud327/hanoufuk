<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class InstituteAirportPickup  extends Model
{
    use HasTranslations;

    protected $guarded = ['id'];

    public $translatable = ['name'];

 public function institute()
    {
        return $this->belongsTo(Institute::class);
    }
}
