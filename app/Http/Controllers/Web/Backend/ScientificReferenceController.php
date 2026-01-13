<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\CMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Scientific;
use Exception;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ScientificReferenceController extends Controller
{
    /**
     * Display a listing of content.
     *
     * @param Request $request
     * @return View|JsonResponse
     * @throws Exception
     */
    public function index(Request $request): View | JsonResponse
    {
        if ($request->ajax()) {
            $data = Scientific::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('reference', function ($data) {
                    return strip_tags(Str::limit(preg_replace('/&nbsp;/', ' ', $data->reference), 100, '...'));
                })

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('scientific.refenence.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-pencil"></i>
                                </a>
                                <a href="' . route('scientific.show', ['id' => $data->id]) . '" type="button" class="btn btn-warning fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-eye"></i>
                                </a>
                                 <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['image', 'action'])
                ->make();
        }
        return view("backend.layout.cms.scientific");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view("backend.layout.scientific.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */

    public function store(Request $request): RedirectResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'reference' => 'required|string|max:1000',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = new Scientific();
            $data->reference = $request->reference;

            $data->save();
            /* header content in the same page, thats why redirect to the same page */
            return redirect()->route('scientific.edit')->with('t-success', 'Created Successfully !!');
            // return redirect()->route('scientific.index')->with('t-success', 'Created Successfully !!');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Something went wrong!' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $data = Scientific::findOrFail($id);
        return view("backend.layout.scientific.edit", compact('data'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id): RedirectResponse
    {
        try {

            $validator = Validator::make($request->all(), [
                'reference' => 'nullable|string|max:1000',

            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = Scientific::findOrFail($id);
            $data->reference = $request->reference;

            $data->save();

            /* header content in the same page, thats why redirect to the same page */
            return redirect()->route('scientific.edit')->with('t-success', 'Updated Successfully!!');
            // return redirect()->route('scientific.index')->with('t-success', 'Updated Successfully!!');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Something went wrong!' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $data = Scientific::findOrFail($id);
        return view('backend.layout.scientific.show', compact('data'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $data = Scientific::findOrFail($id);
            $data->delete();

            // Delete the image file from storage if it exists
            if ($data->image && file_exists(public_path($data->image))) {
                fileDelete(public_path($data->image));
            }

            return response()->json([
                'success' => true,
                'message' => 'Deleted successfully.',
            ]);
        } catch (\Exception) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete the Data.',
            ]);
        }
    }



    /* Scientific Reference Edit */
    public function scientificEdit()
    {
        $data = CMS::find(2);
        return view('backend.layout.cms.scientific', compact('data'));
    }
    /* Scientific Reference Update */
    public function scientificUpdate(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:30000',
            'image_one' => 'nullable|image|mimes:jpeg,jpg,png,svg,webp|max:5120',
        ]);

        $data = CMS::find(2);

        if (!$data) {
            return redirect()->back()->with('t-error', 'Scientific Reference not found');
        }

        // Update the other fields
        $updated = $data->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        // Check and handle image upload for 'image_one'
        if ($request->hasFile('image_one')) {
            // Delete old image if exists
            if (file_exists($data->image_one)) {
                fileDelete($data->image_one);
            }

            // Upload new image
            $imagePath = fileUpload_old($request->file('image_one'), 'scientific', time() . '_' . $request->file('image_one')->getClientOriginalName());
            $data->image_one = $imagePath;
        }

        $data->save();

        return redirect()->route('scientific.edit')->with(
            $updated ? 't-success' : 't-error',
            $updated ? 'Data Updated Successfully' : 'Data update failed!'
        );
    }
}
