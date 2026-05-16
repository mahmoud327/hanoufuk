<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentMethodResource;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Get all payment methods
     */
    public function index()
    {
        $methods = PaymentMethod::all();
        return responseSuccess( PaymentMethodResource::collection($methods));
    }

    /**
     * Get single payment method by id
     */
    public function show($id)
    {
        $method = PaymentMethod::findOrFail($id);
        return new PaymentMethodResource($method);
    }
}
