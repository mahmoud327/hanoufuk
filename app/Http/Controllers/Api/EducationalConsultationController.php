<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EducationalConsultationResource;
use App\Models\EducationalConsultation;
use Illuminate\Http\Request;

class EducationalConsultationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $consultations = EducationalConsultation::latest()->paginate($perPage);

        return responseSuccess([
            'data' => EducationalConsultationResource::collection($consultations->items()),
            'meta' => [
                'current_page' => $consultations->currentPage(),
                'last_page'    => $consultations->lastPage(),
                'per_page'     => $consultations->perPage(),
                'total'        => $consultations->total(),
            ],
        ]);
    }
}
