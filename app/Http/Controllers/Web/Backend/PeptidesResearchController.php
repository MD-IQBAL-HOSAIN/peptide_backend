<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\CitationLibrary;
use Illuminate\Http\Request;
use Exception;
use App\Models\CMS;
use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Models\PrecisionPeptide;
use App\Models\Researcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class PeptidesResearchController extends Controller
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
            $data = CitationLibrary::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('code', function ($data) {
                    return $data->code ?? 'N/A';
                })
                ->addColumn('title', function ($data) {
                    return $data->title
                        ? Str::limit($data->title, 30, '...')
                        : 'N/A';
                })
                ->addColumn('subtitle', function ($data) {
                    return $data->subtitle
                        ? Str::limit($data->subtitle, 30, '...')
                        : 'N/A';
                })
                ->addColumn('serial_no', function ($data) {
                    return $data->serial_no ?? 'N/A';
                })
                ->addColumn('year', function ($data) {
                    return $data->year ?? 'N/A';
                })

                /*  ->addColumn('image', function ($data) {
                    $image = $data->image ? asset($data->image) : asset('frontend/no-image.jpg');
                    return '<img src="' . $image . '" width="60" alt="Article Image"/>';
                }) */

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('peptides.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-pencil"></i>
                                </a>
                                <a href="' . route('peptides.show', ['id' => $data->id]) . '" type="button" class="btn btn-warning fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-eye"></i>
                                </a>
                                 <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['code', 'title', 'subtitle', 'serial_no', 'year', 'action'])
                ->make();
        }
        return view("backend.layout.cms.peptides");
    }





    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view("backend.layout.peptides.create");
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
                'code' => 'required|string|max:255',
                'title' => 'required|string|max:1000',
                'subtitle' => 'required|string|max:1000',
                'serial_no' => 'required|string|max:1000',
                'button_text' => 'required|string|max:200',
                'year' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = new CitationLibrary();
            $data->code = $request->code;
            $data->title = $request->title;
            $data->subtitle = $request->subtitle;
            $data->serial_no = $request->serial_no;
            $data->button_text = $request->button_text;
            $data->year = $request->year;

            $data->save();
            /* header content in the same page, thats why redirect to the same page */
            return redirect()->route('peptides.header.edit')->with('t-success', 'Created Successfully !!');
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
        $data = CitationLibrary::findOrFail($id);
        return view("backend.layout.peptides.edit", compact('data'));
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
                'code' => 'nullable|string|max:255',
                'title' => 'nullable|string|max:1000',
                'subtitle' => 'nullable|string|max:1000',
                'serial_no' => 'nullable|string|max:1000',
                'button_text' => 'nullable|string|max:200',
                'year' => 'nullable|numeric',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = CitationLibrary::findOrFail($id);
            $data->code = $request->code;
            $data->title = $request->title;
            $data->subtitle = $request->subtitle;
            $data->serial_no = $request->serial_no;
            $data->button_text = $request->button_text;
            $data->year = $request->year;
            $data->save();

            /* header content in the same page, thats why redirect to the same page */
            return redirect()->route('peptides.header.edit')->with('t-success', 'Updated Successfully!!');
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
        $data = CitationLibrary::findOrFail($id);
        return view('backend.layout.peptides.show', compact('data'));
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
            $data = CitationLibrary::findOrFail($id);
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














    //cms for Researcher content (edit)
    public function rpeptidesEdit()
    {
        $data = CMS::find(6);
        return view('backend.layout.cms.peptides', compact('data'));
    }

    //cms for Researcher content (update)
    public function peptidesUpdate(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:1000',
            'subtitle' => 'nullable|string|max:1000',
            'feture_one' => 'nullable|string|max:1000',

        ]);

        $data = CMS::find(6);

        if (!$data) {
            return redirect()->back()->with('t-error', 'Researcher Content not found');
        }

        // Update the other fields
        $updated = $data->update([
            'title' => $request->title,
            'description' => $request->description,
            'subtitle' => $request->subtitle,
            'feture_one' => $request->feture_one
        ]);
        // dd($data);
        $data->save();

        return redirect()->route('peptides.header.edit')->with(
            $updated ? 't-success' : 't-error',
            $updated ? 'Data Updated Successfully' : 'Data update failed!'
        );
    }
}
