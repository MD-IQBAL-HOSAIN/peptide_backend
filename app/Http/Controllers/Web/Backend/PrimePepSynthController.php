<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\CMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PrimePepSynthController extends Controller
{
    public function primePepSynthEdit()
    {
        $data = CMS::find(1);
        return view('backend.layout.cms.prime-pep-synth', compact('data'));
    }

    public function primePepSynthUpdate(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'nullable|string|max:1000',
            'subtitle' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:30000',
            'feture_one' => 'nullable|string|max:1000',
            'feture_two' => 'nullable|string|max:1000',
            'feture_three' => 'nullable|string|max:1000',
            // 'feture_four' => 'nullable|string|max:1000',
            'image_one' => 'nullable|image|mimes:jpeg,jpg,png,svg,webp|max:5120',
        ]);

        $data = CMS::find(1);

        if (!$data) {
            return redirect()->back()->with('t-error', 'Home Content One not found');
        }

        // Update the other fields
        $updated = $data->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'feture_one' => $request->feture_one,
            'feture_two' => $request->feture_two,
            'feture_three' => $request->feture_three,
            // 'feture_four' => $request->feture_four,
        ]);

        // Check and handle image upload for 'image_one'
        if ($request->hasFile('image_one')) {
            // Delete old image if exists
            if (file_exists($data->image_one)) {
                fileDelete($data->image_one);
            }

            // Upload new image
            $imagePath = fileUpload_old($request->file('image_one'), 'PrimePepSynth', time() . '_' . $request->file('image_one')->getClientOriginalName());
            $data->image_one = $imagePath;
        }

        $data->save();

        return redirect()->route('prime-pep-synth.edit')->with(
            $updated ? 't-success' : 't-error',
            $updated ? 'Data Updated Successfully' : 'Data update failed!'
        );
    }
}
