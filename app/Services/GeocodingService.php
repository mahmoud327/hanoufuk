<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeocodingService
{
    public function getCityFromCoordinates($latitude, $longitude)
    {
        $apiKey ="AIzaSyD-UsOX5bpGjlJSfj9Q8ejVQjNFEbGFfA4";
        $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
            'latlng' => "{$latitude},{$longitude}",
            'key' => $apiKey,
        ]);

        if ($response->successful()) {
            $results = $response->json('results');
            return $results[0]['formatted_address'] ?? 'Unknown Location';
        }

        return 'Unknown Location';
    }
}

