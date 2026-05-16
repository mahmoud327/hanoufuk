<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

use Spatie\Translatable\HasTranslations;

class Package extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'ad_limit', 'expiry_date'];

    public $translatable = ['name'];

    public function features()
    {
        return $this->belongsToMany(Feature::class);
    }
}
