<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use PHPUnit\Event\Telemetry\System;

class DeviceInfoController extends Controller
{
      public function appInfo(Request $request)
    {
         try {
            $settingsData = Setting::latest()->get();

            if (!$settingsData) {
                return jsonResponse(true, 'System Settings data not found', 200, []);
            }

            return jsonResponse(true, 'System Settings data retrieved successfully', 200, $settingsData);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }

}
