<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\CMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GetinTouchController extends Controller
{
    //cms for get-in-touch content (edit)
    public function getTouchEdit()
    {
        $data = CMS::find(8);
        return view('backend.layout.cms.get-in-touch', compact('data'));
    }

    //cms for get-in-touch product content (update)
    public function getTouchUpdate(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'nullable|string|max:1000',
            'subtitle' => 'nullable|string|max:1000',
            'feture_one' => 'nullable|string|max:200',

        ]);

        $data = CMS::find(8);

        if (!$data) {
            return redirect()->back()->with('t-error', 'Get-in-touch Content not found');
        }

        // Update the other fields
        $updated = $data->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'feture_one' => $request->feture_one,
        ]);

        $data->save();

        return redirect()->route('get-touch.edit')->with(
            $updated ? 't-success' : 't-error',
            $updated ? 'Data Updated Successfully' : 'Data update failed!'
        );
    }
}
