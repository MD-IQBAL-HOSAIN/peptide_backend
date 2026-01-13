<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        try {
            $query = Product::with(['category', 'doses', 'ProductDescriptions'])
                ->where('status', 'active') // only active products
                ->whereHas('category', function ($q) {
                    $q->where('status', 'active'); // only active categories
                })
                // ->latest();
                ->orderBy('title', 'asc'); //clients need alphabetical product listing

            // Check if category_id provided
            if ($request->has('category_id') && ! empty($request->category_id)) {

                // Check if the category actually exists
                $categoryExists = Category::where('id', $request->category_id)
                    ->where('status', 'active') // only active categories count as existing
                    ->exists();

                if (! $categoryExists) {
                    // Category not found or inactive
                    return jsonResponse(true, 'Category not found', 200, []);
                }

                // Filter products by category_id
                $query->where('category_id', $request->category_id);
            }

            // Pagination — default 10 per page
            $perPage  = $request->get('per_page', 10);
            $products = $query->paginate($perPage);

            // Success response
            return jsonResponse(true, 'Products retrieved successfully', 200, $products);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        try {
            $product = Product::with(['category', 'doses', 'ProductDescriptions'])
                ->where('id', $id)
                ->where('status', 'active') // Product must be active
                ->whereHas('category', function ($query) {
                    $query->where('status', 'active'); // Category must also be active
                })
                ->first();

            // If product not found or inactive
            if (! $product) {
                return jsonResponse(true, 'Product not found', 200, []);
            }

            // Success response
            return jsonResponse(true, 'Product details retrieved successfully', 200, $product);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function categoryList()
    {
        try {
            $categories = Category::where('status', 'active')->get();

            if (! $categories) {
                return jsonResponse(true, 'Categories not found', 200, []);
            }

            return jsonResponse(true, 'Categories retrieved successfully', 200, $categories);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }
    /*
 * Display a listing of the resource without category, image and other datas.
  * @return \Illuminate\Http\Response
  */
    public function productLists(Request $request)
    {
        try {
            // Retrieve active products with category relation
            $products = Product::with('category')
                ->where('status', 'active')
                ->orderBy('title', 'asc')
                ->get(); // Get all active products

            // Get all active categories
            $categories = Category::where('status', 'active')->get();

            // Group products by category
            $groupedProducts = $products->groupBy(function ($product) {
                return $product->category->title; // Group by category title
            });

            // Format response to include all categories
            $formattedResponse = [];

            foreach ($categories as $category) {
                $categoryProducts = $groupedProducts->get($category->title, collect());

                // Format the response for the category
                $formattedResponse[] = [
                    'id'             => $category->id,
                    'title'          => $category->title,
                    $category->title => $categoryProducts->map(function ($product) {
                        return [
                            'id'    => $product->id,
                            'title' => $product->title,
                            // Add other product details as needed (e.g., description, price, etc.)
                        ];
                    })->toArray(), // Convert the collection to an array
                ];
            }

            // Success response with grouped products
            return jsonResponse(true, 'Products retrieved successfully', 200, [
                'categories' => $formattedResponse,
            ]);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }

    /**
     * Search products by title and filter by price range.
     * @return \Illuminate\Http\Response
     */
    public function searchProducts(Request $request)
    {
        try {
            // Start the query for active products
            $query = Product::with(['category', 'doses', 'ProductDescriptions'])
                ->where('status', 'active')
                ->orderBy('title', 'asc'); // Optional: order alphabetically by title

            // Search by product title if provided
            if ($request->has('title') && ! empty($request->title)) {
                $query->where('title', 'like', '%' . $request->title . '%');
            }

            // Search by price range if provided
            if ($request->has('min_price') && ! empty($request->min_price)) {
                $query->where('price', '>=', $request->min_price);
            }
            if ($request->has('max_price') && ! empty($request->max_price)) {
                $query->where('price', '<=', $request->max_price);
            }

            // Pagination — default 10 per page
            $perPage = $request->get('per_page', 10);

            // Apply pagination on the query
            $products = $query->paginate($perPage);

            // Success response
            return jsonResponse(true, 'Products retrieved successfully', 200, $products);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }



    /**
     * Top header search box API
     * @return \Illuminate\Http\Response
     */
    public function topSearchProducts(Request $request)
    {
        try {

            // Start the query for active products
            $query = Product::where('status', 'active')
                ->select('id', 'title', 'image');

            // Search by product title if provided
            if ($request->has('title') && ! empty($request->title)) {
                $query->where('title', 'like', '%' . $request->title . '%');
            }

            // Get the results
            $products = $query->get();

            // Success response
            return jsonResponse(true, 'Products retrieved successfully', 200, $products);
        } catch (\Exception $e) {
            return jsonErrorResponse('Something went wrong while retrieving data', 500, [$e->getMessage()]);
        }
    }
}
