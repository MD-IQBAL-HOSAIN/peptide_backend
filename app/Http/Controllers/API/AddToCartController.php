<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Dose;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AddToCartController extends Controller
{
    /**
     * Add product to cart
     */
    public function addToCart(Request $request)
    {
        try {
            // Validate incoming request
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'quantity'   => 'required|integer|min:1',
                'dose_id'    => 'nullable|exists:doses,id',  // dose_id is optional but must exist if provided
            ]);

            if ($validator->fails()) {
                return jsonErrorResponse('Validation failed', 400, $validator->errors()->toArray());
            }

            $userId = Auth::id();
            $product = Product::findOrFail($request->product_id);

            // Stock check: if product quantity is less than requested, return error
            if ($product->quantity < $request->quantity) {
                return jsonResponse(true, 'Not enough stock available', 200, []);
            }

            // If a dose_id is provided, check if it belongs to the given product
            if ($request->dose_id) {
                $dose = Dose::find($request->dose_id);
                if (!$dose || !$product->doses->contains($dose)) {
                    return jsonErrorResponse('Invalid dose for this product', 400, []);
                }
            }

            // If product already exists in cart with the same dose_id, update quantity
            $cart = Cart::where('user_id', $userId)
                ->where('product_id', $request->product_id)
                ->where('dose_id', $request->dose_id)
                ->first();

            if ($cart) {
                // If the cart already has the same product and dose, just update the quantity
                $cart->quantity += $request->quantity;
                $cart->save();
            } else {
                // If not, create a new cart entry with product and dose_id
                $cart = Cart::create([
                    'user_id'    => $userId,
                    'product_id' => $request->product_id,
                    'quantity'   => $request->quantity,
                    'dose_id'    => $request->dose_id, // This ensures each dose_id has its own entry
                ]);
            }

            return jsonResponse(true, 'Product added to cart successfully', 200, [
                'user_id'      => $userId,
                'user_name'    => $cart->user->name,
                'product_id'   => $cart->product->id,
                'product_name' => $cart->product->title,
                'quantity'     => $cart->quantity,
                'dose_id'      => $cart->dose_id,  // Return the dose_id for confirmation
            ]);
        } catch (Exception $e) {
            return jsonErrorResponse('Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * cart item quantity Plus
     */
    public function qtyPlus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'quantity'   => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return jsonErrorResponse($validator->errors()->first(), 422);
            }

            $user     = Auth::user();
            $cartItem = Cart::where('user_id', $user->id)
                ->where('product_id', $request->product_id)
                ->first();

            if (! $cartItem) {
                return jsonResponse(true, 'Product not found in cart!', 200, []);
            }

            $cartItem->quantity += $request->quantity;

            $cartItem->save();

            return jsonResponse(true, 'Cart item quantity updated successfully!', 200, [
                'cart_item' => $cartItem,
            ]);
        } catch (Exception $e) {
            return jsonErrorResponse('Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * cart item quantity Minus
     */
    public function qtyMinus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'quantity'   => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return jsonErrorResponse($validator->errors()->first(), 422);
            }

            $user = Auth::user();

            $cartItem = Cart::where('user_id', $user->id)
                ->where('product_id', $request->product_id)
                ->first();

            if (! $cartItem) {
                return jsonResponse(true, 'Product not found in cart!', 200, []);
            }

            if ($cartItem->quantity <= $request->quantity) {
                $cartItem->quantity = 0;
            } else {
                $cartItem->quantity -= $request->quantity;
            }

            $cartItem->save();

            return jsonResponse(true, 'Cart item quantity updated successfully!', 200, [
                'cart_item' => $cartItem,
            ]);
        } catch (Exception $e) {
            return jsonErrorResponse('Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|exists:products,id',
                'dose_id'    => 'nullable|exists:doses,id',
            ]);

            if ($validator->fails()) {
                return jsonErrorResponse($validator->errors()->first(), 422);
            }

            $user = Auth::user();
            $productId = $request->product_id;
            $doseId = $request->dose_id;

            // If dose_id is provided, remove cart item by product_id and dose_id
            if ($doseId) {
                $cartItem = Cart::where('user_id', $user->id)
                    ->where('product_id', $productId)
                    ->where('dose_id', $doseId)
                    ->first();

                if (!$cartItem) {
                    return jsonResponse(true, 'Dose not found in the cart!', 200, []);
                }

                $product = $cartItem->product;
                $cartItem->delete();

                return jsonResponse(true, 'Dose removed from cart successfully!', 200, [
                    'product_details' => [
                        'name'  => $product->title,
                        'price' => $product->price,
                        'image' => $product->image,
                        'dose'  => [
                            'dose_id' => $cartItem->dose_id,
                            'mg'      => $cartItem->dose->mg,
                            'dose_price' => $cartItem->dose->price,
                        ],
                    ],
                ]);
            }

            // If no dose_id is provided, remove all cart items for the given product_id
            $cartItems = Cart::where('user_id', $user->id)
                ->where('product_id', $productId)
                ->get();

            if ($cartItems->isEmpty()) {
                return jsonResponse(true, 'Product did not found in the cart!', 200, []);
            }

            // Delete all cart items related to the product_id
            $product = $cartItems->first()->product;  // Get product info from the first cart item
            $cartItems->each->delete();  // Delete all cart items for this product

            return jsonResponse(true, 'Product removed from cart successfully!', 200, [
                'product_details' => [
                    'name'  => $product->title,
                    'price' => $product->price,
                    'image' => $product->image,
                ],
            ]);
        } catch (Exception $e) {
            return jsonErrorResponse('Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }


    /**
     * Get all cart items of a user
     */

    public function getCart()
    {
        try {
            $user = Auth::user();

            $carts = $user->carts()->with('product', 'dose')->latest()->get();

            // Grouping cart items by product_id
            $groupedCarts = $carts->groupBy(function ($cart) {
                return $cart->product_id;  // Group by product_id
            });

            // Calculate the total quantity of all cart items
            $cartCount = (int) Cart::where('user_id', $user->id)->sum('quantity');

            // Calculate the total dose price for all cart items
            $totalDosePrice = $groupedCarts->map(function ($items, $productId) {
                return $items->sum(function ($item) {
                    if ($item->dose_id) {
                        // If dose_id exists, calculate price using the dose
                        return $item->dose->price * $item->quantity;
                    }
                    // If dose_id is null, use the product's price
                    return $item->product->price * $item->quantity;
                });
            })->sum(); // Sum all doses prices for all grouped items

            // Prepare the response structure
            $responseItems = $groupedCarts->map(function ($items, $productId) {
                $product = $items->first()->product;  // Get the product information from the first cart item of each group

                // Return product with its doses in the cart
                $response = [
                    'product_id'   => $product->id,
                    'product_name' => $product->title,
                    'product_price' => $product->price,
                    'product_image' => $product->image,
                ];

                // Add doses if dose_id is not null
                $doses = $items->map(function ($item) use ($product) {
                    if ($item->dose_id) {
                        return [
                            'dose_id' => $item->dose_id,
                            'mg' => $item->dose->mg,
                            'dose_price' => $item->dose->price,
                            'quantity' => $item->quantity,
                            'dose_image' => $item->dose->image
                        ];
                    }

                    // Skip doses if dose_id is null
                    return null;
                })->filter(); // Filter out null values

                // Include doses in the response only if they exist
                if ($doses->isNotEmpty()) {
                    $response['doses'] = $doses;
                }

                return $response;
            });

            // Return response with the grouped cart items, total dose price, and total cart item count
            return jsonResponse(true, 'Cart items retrieved successfully!', 200, [
                'cart_items'       => $responseItems,
                'cart_item_count'  => $cartCount,
                'total_dose_price' => $totalDosePrice  // Return total dose price
            ]);
        } catch (Exception $e) {
            return jsonErrorResponse('Something went wrong', 500, ['error' => $e->getMessage()]);
        }
    }
}
