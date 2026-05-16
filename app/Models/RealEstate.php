<?php
namespace App\Models;

use App\Models\User;
use App\Services\GeocodingService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class RealEstate extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;
    protected $guarded = ['id'];
    use HasTranslations;
                               // In App\Models\RealEstate.php
    const STATUS_ALL      = 8; // Special case to show all
    const STATUS_PENDING  = 0; // Waiting approval
    const STATUS_ACTIVE   = 1; // Active listings
    const STATUS_INACTIVE = 2; // Manually deactivated
    const STATUS_EXPIRED  = 3; // Automatically expired

    public $translatable = ['description', 'title'];
    protected $casts     = [
        'videos' => 'json',
    ];
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }
    public function areaRelation(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function scopeFilterByStatus($query, $status)
    {

        return $query->where('is_active', $status);
    }
    public function getLocationAttribute()
    {
        if (empty($this->lat) || empty($this->long)) {
            return 'Unknown Location';
        }
        return app(GeocodingService::class)->getCityFromCoordinates($this->lat, $this->long);
    }

    public function getStartDate()
    {
        if ($this->start_date > now()) {
            return 'قادم';
        } else if ($this->start_date == now()) {
            return 'جارى';
        } else {
            return 'منتهى';
        }
    }

    public function realEstateFeatureLists()
    {
        return $this->hasMany(
            RealEstateFeature::class,
        );
    }

    public function scopeFilter($query, $filters)
    {

        return $query
            ->when(isset($filters['type']), fn($q) => $q->where('type', $filters['type']))
            ->when(isset($filters['status']), function ($q) use ($filters) {
                if ($filters['status'] != self::STATUS_ALL) {
                    $q->filterByStatus($filters);
                }
            })->when(isset($filters['area_id']), fn($q) => $q->where('area_id', $filters['area_id']))
            ->when(isset($filters['is_distinguished']), fn($q) => $q->where('is_distinguished', $filters['is_distinguished']))
            ->when(isset($filters['search']), function ($q) use ($filters) {
                $q->where(function ($query) use ($filters) {
                    $query->where('description->ar', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('description->en', 'like', '%' . $filters['search'] . '%')
                        ->orwhere('title->ar', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('title->en', 'like', '%' . $filters['search'] . '%');
                });
            })
            ->when(isset($filters['price_from']), fn($q) => $q->where('price', '>=', (int) $filters['price_from']))
            ->when(isset($filters['price_to']), fn($q) => $q->where('price', '<=', (int) $filters['price_to']))
            // باقي الفلاتر حسب الحاجة
            ->when(isset($filters['category_id']) && $filters['category_id'] != 8, function ($q) use ($filters) {
                $q->where('category_id', $filters['category_id']);
            });

    }

    // App\Models\Auction.php

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

}
