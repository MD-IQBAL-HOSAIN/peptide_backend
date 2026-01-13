<?php

namespace App\Http\Controllers\API;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ContactUsController extends Controller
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
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:150',
                'subject' => 'required|string|max:1000',
                'message' => 'required|string|max:5000',
            ]);

            // If validation fails
            if ($validator->fails()) {
                jsonErrorResponse('Validation failed', 422, $validator->errors()->toArray());
            }

            // Save contact data
            // ContactUs::create($validator->validated());
            $message = ContactUs::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message,
            ]);

            // Success response
            return jsonResponse(true, 'Contact Us form submitted successfully.', 200, $message);
        } catch (\Exception $e) {
            // Error response
            return jsonErrorResponse('Something went wrong while submitting contact form', 500, [$e->getMessage()]);
        }
    }
}
