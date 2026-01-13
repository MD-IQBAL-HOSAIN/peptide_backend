<?php

namespace App\Http\Controllers\Web\Backend;

use Exception;
use App\Models\Dose;
use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class DoseController extends Controller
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
            $data = \App\Models\Dose::with('product')->latest()->get();


            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('product', function ($data) {
                    $product_title = $data->product->title ?? 'N/A';
                    return $product_title;
                })

                ->addColumn('mg', function ($data) {
                    $mg = $data->mg ?? 'N/A';
                    return $mg;
                })
                ->addColumn('price', function ($data) {
                    $price = $data->price ?? 'N/A';
                    return $price;
                })
                ->addColumn('image', function ($data) {
                    $image = $data->image ? asset($data->image) : asset('frontend/no-image.jpg');
                    return '<img src="' . $image . '" width="60" alt=" Product Image"/>';
                })

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('dose.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-pencil"></i>
                                </a>

                                 <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['product', 'mg', 'price', 'image', 'action'])
                ->make(true);
        }
        return view("backend.layout.dose.index");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $products = Product::all();
        return view("backend.layout.dose.create", compact('products'));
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
            // Validate input data
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'mg' => 'required|numeric', // mg should be numeric
                'price' => 'nullable|numeric',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            // Check for validation errors
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Store Dose data
            $dose = new Dose();
            $dose->product_id = $request->product_id;
            $dose->mg = $request->mg;
            $dose->price = $request->price;

            if ($request->hasFile('image')) {
                $imagePath = fileUpload_old($request->file('image'), 'doses', time() . '_' . $request->file('image')->getClientOriginalName());
                if ($imagePath !== null) {
                    $dose->image = $imagePath;
                }
            }


            $dose->save();

            return redirect()->route('dose.index')->with('t-success', 'Product Dose created successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Something went wrong! ' . $e->getMessage());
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
        // Fetch all products to populate the product dropdown
        $products = Product::all();
        $dose = Dose::findOrFail($id);
        return view('backend.layout.dose.edit', compact('dose', 'products'));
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
            // Validate input data
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'mg' => 'required|numeric', // mg should be numeric
                'price' => 'nullable|numeric',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',

            ]);

            // Check for validation errors
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // Update the Dose data
            $dose = Dose::findOrFail($id);
            $dose->product_id = $request->product_id;
            $dose->mg = $request->mg;
            $dose->price = $request->price;

            if ($request->hasFile('image')) {
                if ($dose->image !== null) {
                    fileDelete(public_path($dose->image));
                }

                $imagePath = fileUpload_old($request->file('image'), 'doses', time() . '_' . $request->file('image')->getClientOriginalName());
                if ($imagePath !== null) {
                    $dose->image = $imagePath;
                }
            }

            $dose->save();

            return redirect()->route('dose.index')->with('t-success', 'Product Dose updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', 'Something went wrong! ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */

    public function show($id)
    {
        try {
            // Eager load 'category' and 'doses' relationships to reduce N+1 query problem
            $data = Dose::with(['category', 'doses'])->findOrFail($id);

            // Pass the data to the view
            return view('backend.layout.dose.show', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('product.index')->with('t-error', 'Product not found!');
        }
    }


    /**
     * Update the status of the specified resource.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse
    {
        $data = Dose::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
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
            $data = Dose::findOrFail($id);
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
}
