<?php

// app/Http/Controllers/Api/PreferredTimeController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PreferredTimeResource;
use App\Models\PreferredTime;

class PreferredTimeController extends Controller
{
    public function index()
    {
        $times = PreferredTime::all();
        return responseSuccess(PreferredTimeResource::collection($times));
    }
}
