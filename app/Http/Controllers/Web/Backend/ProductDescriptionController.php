<?php
namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductDescription;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductDescriptionController extends Controller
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
            $data = \App\Models\ProductDescription::with('product')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('product', function ($data) {
                    $product = $data->product->title ?? 'N/A';
                    return $product;
                })
                ->addColumn('title', function ($data) {
                    $title = $data->title ?? 'N/A';
                    return Str::limit($title, 30, '...');
                })
                ->addColumn('image_one', function ($data) {
                    $image_one = $data->image_one ? asset($data->image_one) : asset('frontend/no-image.jpg');
                    return '<img src="' . $image_one . '" width="60" alt=" Product Image"/>';
                })
                ->addColumn('image_two', function ($data) {
                    $image_two = $data->image_two ? asset($data->image_two) : asset('frontend/no-image.jpg');
                    return '<img src="' . $image_two . '" width="60" alt=" Product Image"/>';
                })
                ->addColumn('description', function ($data) {
                    return strip_tags(Str::limit(preg_replace('/&nbsp;/', ' ', $data->description), 60, '...'));
                })

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('description.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-pencil"></i>
                                </a>

                                 <a href="' . route('description.show', ['id' => $data->id]) . '" type="button" class="btn btn-warning fs-14 text-white edit-icn" title="show">
                                    <i class="mdi mdi-eye"></i>
                                </a>

                                 <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['title', 'product', 'image_one', 'image_two', 'description', 'action'])
                ->make();
        }
        return view("backend.layout.product_description.index");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $products = Product::all();
        return view("backend.layout.product_description.create", compact('products'));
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
                'product_id'  => 'required|exists:products,id',
                'title'       => 'required|string|max:500',
                'description' => 'required|string|max:60000',
                'image_one'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'image_two'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'image_three' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'image_four'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',

            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Create new ProductDescription entry
            $data              = new ProductDescription();
            $data->product_id  = $request->product_id;
            $data->description = $request->description;
            $data->title       = $request->title;

            // Upload image one
            if ($request->hasFile('image_one')) {
                $imageOnePath = fileUpload_old(
                    $request->file('image_one'),
                    'productsDescription',
                    time() . '_' . $request->file('image_one')->getClientOriginalName()
                );

                if ($imageOnePath !== null) {
                    $data->image_one = $imageOnePath;
                }
            }

            // Upload image two
            if ($request->hasFile('image_two')) {
                $imageTwoPath = fileUpload_old(
                    $request->file('image_two'),
                    'productsDescription',
                    time() . '_' . $request->file('image_two')->getClientOriginalName()
                );

                if ($imageTwoPath !== null) {
                    $data->image_two = $imageTwoPath;
                }
            }
            // Upload image three
            if ($request->hasFile('image_three')) {
                $imageThreePath = fileUpload_old(
                    $request->file('image_three'),
                    'productsDescription',
                    time() . '_' . $request->file('image_three')->getClientOriginalName()
                );

                if ($imageThreePath !== null) {
                    $data->image_three = $imageThreePath;
                }
            }
            // Upload image Four
            if ($request->hasFile('image_four')) {
                $imageFourPath = fileUpload_old(
                    $request->file('image_four'),
                    'productsDescription',
                    time() . '_' . $request->file('image_four')->getClientOriginalName()
                );

                if ($imageFourPath !== null) {
                    $data->image_four = $imageFourPath;
                }
            }

            $data->save();

            return redirect()->route('description.index')->with('t-success', 'Product description created successfully!');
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
        $products = Product::all();
        $data     = ProductDescription::findOrFail($id);
        return view("backend.layout.product_description.edit", compact('data', 'products'));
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
                'product_id'  => 'required|exists:products,id',
                'title'       => 'nullable|string|max:500',
                'description' => 'nullable|string|max:60000',
                'image_one'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'image_two'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'image_three' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'image_four'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data              = ProductDescription::findOrFail($id);
            $data->product_id  = $request->product_id;
            $data->description = $request->description;
            $data->title       = $request->title;

            // Upload image one
            if ($request->hasFile('image_one')) {
                if ($data->image_one !== null) {
                    fileDelete(public_path($data->image_one));
                }
                $imageOnePath = fileUpload_old(
                    $request->file('image_one'),
                    'productsDescription',
                    time() . '_' . $request->file('image_one')->getClientOriginalName()
                );
                if ($imageOnePath !== null) {
                    $data->image_one = $imageOnePath;
                }
            }

            // Upload image two
            if ($request->hasFile('image_two')) {
                if ($data->image_two !== null) {
                    fileDelete(public_path($data->image_two));
                }
                $imageTwoPath = fileUpload_old(
                    $request->file('image_two'),
                    'productsDescription',
                    time() . '_' . $request->file('image_two')->getClientOriginalName()
                );
                if ($imageTwoPath !== null) {
                    $data->image_two = $imageTwoPath;
                }
            }

            // Upload image three
            if ($request->hasFile('image_three')) {
                if ($data->image_three !== null) {
                    fileDelete(public_path($data->image_three));
                }
                $imageThreePath = fileUpload_old(
                    $request->file('image_three'),
                    'productsDescription',
                    time() . '_' . $request->file('image_three')->getClientOriginalName()
                );

                if ($imageThreePath !== null) {
                    $data->image_three = $imageThreePath;
                }
            }
            // Upload image Four
            if ($request->hasFile('image_four')) {
                if ($data->image_four !== null) {
                    fileDelete(public_path($data->image_four));
                }
                $imageFourPath = fileUpload_old(
                    $request->file('image_four'),
                    'productsDescription',
                    time() . '_' . $request->file('image_four')->getClientOriginalName()
                );

                if ($imageFourPath !== null) {
                    $data->image_four = $imageFourPath;
                }
            }

            $data->save();

            return redirect()->route('description.index')->with('t-success', 'Updated Successfully!');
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
            $data = ProductDescription::with(['product.category', 'product.doses'])->findOrFail($id);

            return view('backend.layout.product_description.show', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('description.index')->with('t-error', 'Product description not found!');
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
            $data = ProductDescription::findOrFail($id);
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
