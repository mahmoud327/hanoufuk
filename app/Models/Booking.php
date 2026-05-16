<?php
// app/Models/Setting.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Booking extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;

    protected $guarded = ['id'];

    protected $casts = [
        'extra_data' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
  public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function getStatusTextAttribute()
{
    $statuses = config('booking.statuses');
    return __('lang.' . ($statuses[$this->status] ?? 'pending'));
}

}