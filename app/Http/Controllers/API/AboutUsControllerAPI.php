<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;

class AboutUsControllerAPI extends Controller
{
    public function index(Request $request)
    {
        try {
            $aboutUs = AboutUs::latest()->get();

            if (! $aboutUs) {
                return jsonResponse(true, 'About Us CMS data not found', 200, []);
            }

            return jsonResponse(true, 'About Us CMS data retrieved successfully', 200, $aboutUs);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }
}
