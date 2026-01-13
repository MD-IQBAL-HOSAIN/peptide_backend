<?php
namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutUsController extends Controller
{
    public function edit()
    {
        $data = AboutUs::find(1);
        return view('backend.layout.cms.about', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title'       => 'nullable|string|max:1000',
            'subtitle'    => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:30000',
            'image'       => 'nullable|image|mimes:jpeg,jpg,png,svg,webp|max:5120',
        ]);

        $data = AboutUs::find(1);

        if (! $data) {
            return redirect()->back()->with('t-error', 'About Us not found');
        }

        // Update the other fields
        $updated = $data->update([
            'title'       => $request->title,
            'subtitle'    => $request->subtitle,
            'description' => $request->description,
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if (file_exists($data->image)) {
                fileDelete($data->image);
            }

            // Upload new image
            $imagePath   = fileUpload_old($request->file('image'), 'aboutus', time() . '_' . $request->file('image')->getClientOriginalName());
            $data->image = $imagePath;
        }

        $data->save();

        return redirect()->route('about-us.edit')->with(
            $updated ? 't-success' : 't-error',
            $updated ? 'Data Updated Successfully' : 'Data update failed!'
        );
    }
}
