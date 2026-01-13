<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\CMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Models\PrecisionPeptide;
use App\Models\Researcher;
use App\Models\ScientificInsight;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ScientificInsightsController extends Controller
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
            $data = ScientificInsight::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('title', function ($data) {
                    return $data->title ?? 'N/A';
                })
                 ->addColumn('subtitle', function ($data) {
                    return strip_tags(Str::limit(preg_replace('/&nbsp;/', ' ', $data->subtitle), 100, '...'));
                })
               /*  ->addColumn('image', function ($data) {
                    $image = $data->image ? asset($data->image) : asset('frontend/no-image.jpg');
                    return '<img src="' . $image . '" width="60" alt="Article Image"/>';
                }) */

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('insights.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-pencil"></i>
                                </a>
                                <a href="' . route('insights.show', ['id' => $data->id]) . '" type="button" class="btn btn-warning fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-eye"></i>
                                </a>
                                 <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['title', 'subtitle', 'action'])
                ->make();
        }
        return view("backend.layout.cms.insights");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view("backend.layout.insights.create");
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
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:10000',
                // 'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = new ScientificInsight();
            $data->title = $request->title;
            $data->subtitle = $request->subtitle;

           /*  if ($request->hasFile('image')) {
                $imagePath = fileUpload_old($request->file('image'), 'ScientificInsight', time() . '_' . $request->file('image')->getClientOriginalName());
                if ($imagePath !== null) {
                    $data->image = $imagePath;
                }
            } */

            $data->save();
            /* header content in the same page, thats why redirect to the same page */
            return redirect()->route('insights.header.edit')->with('t-success', 'Created Successfully !!');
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
        $data = ScientificInsight::findOrFail($id);
        return view("backend.layout.insights.edit", compact('data'));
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
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:10000',
                // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = ScientificInsight::findOrFail($id);
            $data->title = $request->title;
            $data->subtitle = $request->subtitle;

            /* if ($request->hasFile('image')) {
                if ($data->image !== null) {
                    fileDelete(public_path($data->image));
                }

                $imagePath = fileUpload_old($request->file('image'), 'ScientificInsight', time() . '_' . $request->file('image')->getClientOriginalName());
                if ($imagePath !== null) {
                    $data->image = $imagePath;
                }
            } */

            $data->save();

            /* header content in the same page, thats why redirect to the same page */
            return redirect()->route('insights.header.edit')->with('t-success', 'Updated Successfully!!');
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
        $data = ScientificInsight::findOrFail($id);
        return view('backend.layout.insights.show', compact('data'));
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
            $data = ScientificInsight::findOrFail($id);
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




    //cms for  content (edit)
    public function insightsEdit()
    {
        $data = CMS::find(7);
        return view('backend.layout.cms.insights', compact('data'));
    }

    //cms for  content (update)
    public function insightsUpdate(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'nullable|string|max:1000',
            'subtitle' => 'nullable|string|max:1000'
        ]);

        $data = CMS::find(7);

        if (!$data) {
            return redirect()->back()->with('t-error', 'Scientific Insights Content not found');
        }

        // Update the other fields
        $updated = $data->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle
        ]);

        $data->save();

        return redirect()->route('insights.header.edit')->with(
            $updated ? 't-success' : 't-error',
            $updated ? 'Data Updated Successfully' : 'Data update failed!'
        );
    }
}
