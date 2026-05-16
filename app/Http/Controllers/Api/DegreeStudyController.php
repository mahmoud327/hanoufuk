<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DegreeStudy;
use App\Http\Resources\DegreeStudyResource;
use Illuminate\Http\Request;

class DegreeStudyController extends Controller
{
    public function index()
    {
        return responseSuccess(DegreeStudyResource::collection(DegreeStudy::all()));
    }
}
  