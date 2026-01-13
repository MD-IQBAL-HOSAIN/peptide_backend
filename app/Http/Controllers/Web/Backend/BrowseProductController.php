<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\CMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BrowseProductController extends Controller
{
    //cms for browse product content (edit)
    public function browseEdit()
    {
        $data = CMS::find(5);
        return view('backend.layout.cms.browse', compact('data'));
    }

    //cms for Browse product content (update)
    public function browseUpdate(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'nullable|string|max:1000',
            'subtitle' => 'nullable|string|max:1000',
            'feture_one' => 'nullable|string|max:200',

        ]);

        $data = CMS::find(5);

        if (!$data) {
            return redirect()->back()->with('t-error', 'Researcher Content not found');
        }

        // Update the other fields
        $updated = $data->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'feture_one' => $request->feture_one,
        ]);

        $data->save();

        return redirect()->route('browse.edit')->with(
            $updated ? 't-success' : 't-error',
            $updated ? 'Data Updated Successfully' : 'Data update failed!'
        );
    }
}
