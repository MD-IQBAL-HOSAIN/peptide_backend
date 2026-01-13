<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ShippingInfo;

class ShippingInfoController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $userId = auth()->id();
        if (!$userId) {
            return jsonErrorResponse('User not authenticated', 401);
        }

        try {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:30',
                'company_name' => 'nullable|string|max:255',
                'address' => 'required|string|max:1000',
                'country' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'zip_code' => 'required|string|max:100',
            ]);

            // If validation fails
            if ($validator->fails()) {
                return jsonErrorResponse('Validation failed', 422, $validator->errors()->toArray());
            }

            // Save Shipping INfo data
            $message = ShippingInfo::create([
                'user_id' =>  $userId,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'company_name' => $request->company_name,
                'address' => $request->address,
                'country' => $request->country,
                'city' => $request->city,
                'state' => $request->state,
                'zip_code' => $request->zip_code
            ]);

            // Success response
            return jsonResponse(true, 'Shipping info submitted successfully.', 200, $message);
        } catch (\Exception $e) {
            // Error response
            return jsonErrorResponse('Something went wrong while submitting Shipping info data', 500, [$e->getMessage()]);
        }
    }
}
