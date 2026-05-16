<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InstituteOfferResource;
use App\Models\InstituteOffer;
use Illuminate\Http\Request;

class InstituteOfferController extends Controller
{
    /**
     * كل العروض
     */
    public function index(Request $request)
    {
        $offers = InstituteOffer::with([
            'institute.country',
            'institute.city',
            'courses',
            'features',
            'media'
        ])
        ->where('is_active', 1)
        ->paginate($request->paginate ?? 10);

        $data = InstituteOfferResource::collection($offers)
            ->response()
            ->getData(true);

        return responseSuccess([
            'offers' => $data['data'],
            'meta'   => $data['meta'],
        ]);
    }

    /**
     * تفاصيل عرض واحد
     */
    public function show($id)
    {
        $offer = InstituteOffer::with([
            'institute.country',
            'institute.city',
            'courses',
            'features',
            'media'
        ])->findOrFail($id);

        return responseSuccess(new InstituteOfferResource($offer));
    }

    /**
     * عروض معهد معين
     */
    public function instituteOffers($instituteId)
    {
        $offers = InstituteOffer::with(['courses', 'features', 'media'])
            ->where('institute_id', $instituteId)
            ->where('is_active', 1)
            ->get();

        return responseSuccess(
            InstituteOfferResource::collection($offers)
        );
    }
}
