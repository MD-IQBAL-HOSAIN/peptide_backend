<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Subscribe;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|max:200',
            ]);

            // If validation fails
            if ($validator->fails()) {
                jsonErrorResponse('Validation failed', 422, $validator->errors()->toArray());
            }

            // Save subscribe data
            $message = Subscribe::create([
                'email' => $request->email
            ]);

            // Success response
            return jsonResponse(true, 'Subscribed successfully done !!', 200, $message);
        } catch (\Exception $e) {
            // Error response
            return jsonErrorResponse('Something went wrong while submitting data', 500, [$e->getMessage()]);
        }
    }
}
