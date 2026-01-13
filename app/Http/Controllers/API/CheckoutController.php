<?php

namespace App\Http\Controllers\API;

use Stripe\Stripe;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Stripe\Checkout\Session as StripeSession;
use App\Models\{Cart, Product, Dose, Tax, Order};

class CheckoutController extends Controller
{
    /**
     * Start checkout
     */
    public function checkout1(Request $request)
    {
        $user = $request->user();
        $carts = Cart::where('user_id', $user->id)->with('product')->get();

        // Log cart data for debugging
        Log::info('Cart Data', ['user_id' => $user->id, 'cart_count' => $carts->count()]);

        if ($carts->isEmpty()) {
            return jsonErrorResponse('Your cart is empty.', 422);
        }

        $subtotal = 0;
        $lineItems = [];

        foreach ($carts as $cart) {
            $originalPrice = $cart->product->price;

            // Check if dose is selected
            if ($cart->dose_id) {
                $dose = Dose::find($cart->dose_id);
                if ($dose && $dose->product_id == $cart->product->id) {
                    $originalPrice = $dose->price;
                }
            }

            $subtotal += $originalPrice * $cart->quantity;

            // Stripe line item for product
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $cart->product->title],
                    'unit_amount' => intval($originalPrice * 100),
                ],
                'quantity' => $cart->quantity,
            ];
        }

        // Log subtotal for debugging
        Log::info('Subtotal Calculation', ['subtotal' => $subtotal]);

        // Calculate total tax
        $tax = Tax::first();
        $taxPercentage = $tax ? $tax->tax : 0;
        $taxAmount = $tax ? ($subtotal * $tax->tax / 100) : 0;

        // Add tax as separate line item for Stripe display
        if ($taxAmount > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Tax (' . $tax->tax . '%)'],
                    'unit_amount' => intval($taxAmount * 100),
                ],
                'quantity' => 1,
            ];
        }

        // Final total including tax
        $total = $subtotal + $taxAmount;

        if ($total <= 0) {
            return response()->json(['status' => false, 'message' => 'Invalid total amount'], 422);
        }

        // Stripe payment session creation
        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            DB::beginTransaction();

            // Create pending order
            $order = Order::create([
                'user_id' => $user->id,
                'payment_id' => null,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'subtotal' => $subtotal,
                'total_amount' => $total,
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            // Log Order Creation
            Log::info('Order Created', ['order_id' => $order->id]);

            // Create OrderDetails with tax distribution
            foreach ($carts as $cart) {
                $product = $cart->product;
                $unitPrice = $product->price;

                // Apply dose price if selected
                if ($cart->dose_id) {
                    $dose = Dose::find($cart->dose_id);
                    if ($dose && $dose->product_id == $product->id) {
                        $unitPrice = $dose->price;
                    }
                }

                $itemSubtotal = $unitPrice * $cart->quantity;
                $itemTax = $taxPercentage > 0 ? ($itemSubtotal * $taxPercentage / 100) : 0;
                $itemTotal = $itemSubtotal + $itemTax;

                \App\Models\OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $cart->quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $itemTotal,
                ]);
            }

            // Log Order Details Created
            Log::info('Order Details Created', ['order_id' => $order->id]);


            // Log the order_id and session_id before creating Stripe session
            Log::info('Creating Stripe Session', [
                'order_id' => $order->id,
                'session_id' => '{CHECKOUT_SESSION_ID}', // This will be replaced with actual session ID by Stripe
            ]);

            // Create Stripe session for payment
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('order.success') . '?order=' . $order->id . '&session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('order.cancel', ['order' => $order->id]),
            ]);

            $order->update(['payment_id' => $session->id]);

            DB::commit();

            // Log Stripe Session Created
            Log::info('Stripe Session Created', ['session_id' => $session->id]);

            return response()->json([
                'status' => true,
                'message' => 'Stripe checkout session created',
                'url' => $session->url,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Error', ['error' => $e->getMessage()]);
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }




    /**
     * Payment success callback
     */

    public function success(Request $request)
    {
        try {
            // Log the entire request data to see what’s coming in
            Log::info('Stripe Success Hit', $request->all());

            $orderId   = $request->order;
            $sessionId = $request->session_id;

            if (!$orderId || !$sessionId) {
                Log::error('Missing Order ID or Session ID');
                return view('checkout.cancel')->with('t-error', 'Order ID or Session ID missing.');
            }

            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            // Retrieve the session and payment intent from Stripe
            $session = \Stripe\Checkout\Session::retrieve($sessionId);
            $paymentIntent = \Stripe\PaymentIntent::retrieve($session->payment_intent);

            // Log the paymentIntent for debugging
            Log::info('Stripe PaymentIntent', ['paymentIntent' => $paymentIntent]);

            $order = Order::findOrFail($orderId);

            $statusMap = [
                'succeeded' => 'paid',
                'processing' => 'paid',
                'requires_capture' => 'paid',
                'canceled' => 'failed',
            ];

            $stripeStatus = $paymentIntent->status;
            $paymentStatus = $statusMap[$stripeStatus] ?? 'pending';

            // Log the payment status update
            Log::info('Order Update', ['orderId' => $orderId, 'paymentStatus' => $paymentStatus]);

            $order->update([
                'payment_id' => $paymentIntent->id,
                'payment_status' => $paymentStatus,
                'status' => $paymentStatus === 'paid' ? 'processing' : $order->status,
            ]);

            if ($paymentStatus === 'paid') {
                // Reduce product quantity based on cart
                $carts = Cart::where('user_id', $order->user_id)->get();
                foreach ($carts as $cart) {
                    $product = $cart->product;
                    if ($product) {
                        $product->quantity = max(0, $product->quantity - $cart->quantity);
                        $product->save();
                    }
                }

                // Log cart deletion
                Log::info('Cart Deleted for User', ['userId' => $order->user_id]);
                // Clear the user's cart
                Cart::where('user_id', $order->user_id)->delete();
            }

            return redirect()->to(env('CHECKOUT_SUCCESS_URL'))
                ->with('t-success', 'Payment successful! Your order has been placed.');
        } catch (\Exception $e) {
            Log::error('Payment Success Error', ['error' => $e->getMessage()]);
            return redirect()->to(env('CHECKOUT_CANCEL_URL'))
                ->with('t-error', 'Something went wrong during payment. Error message: ' . $e->getMessage());
        }
    }



    /**
     * Payment cancel callback
     */
    public function cancel(Request $request)
    {
        try {
            $orderId = $request->order;
            $order = Order::findOrFail($orderId);

            $order->update([
                'payment_status' => 'failed',
                'status' => 'cancelled'
            ]);

            return redirect()->to(env('CHECKOUT_CANCEL_URL'))
                ->with('t-error', 'Payment was cancelled. Please try again.');
            /*
           //for app(flutter)
           return view('checkout.cancel')
                ->with('t-error', 'Payment was cancelled. Please try again.'); */
        } catch (\Exception $e) {
            return redirect()->to(env('CHECKOUT_CANCEL_URL'))
                ->with('t-error', 'Something went wrong during payment. Error message: ' . $e->getMessage());

            /*  return view('checkout.cancel')
                ->with('t-error', 'Something went wrong during cancellation.'); */
        }
    }



    /*
    * Start checkout with BarterPay
    */
    public function checkout(Request $request)
    {
        $user = $request->user();
        $carts = Cart::where('user_id', $user->id)->with('product')->get();

        // Log cart data for debugging
        Log::info('Checkout Started', [
            'user_id'     => $user->id,
            'cart_count'  => $carts->count(),
        ]);

        if ($carts->isEmpty()) {
            Log::error('Cart Empty', ['user_id' => $user->id]);
            return response()->json(['status' => false, 'message' => 'Your cart is empty.'], 422);
        }

        $subtotal = 0;
        $lineItems = [];

        // Calculate the subtotal and prepare line items for BarterPay
        foreach ($carts as $cart) {
            $originalPrice = $cart->product->price;

            // Log product details for debugging
            Log::info('Product Details', [
                'product_id'      => $cart->product->id,
                'product_title'   => $cart->product->title ?? null,
                'original_price'  => $originalPrice,
                'quantity'        => $cart->quantity,
                'dose_id'         => $cart->dose_id,
            ]);

            // Check if dose is selected
            if ($cart->dose_id) {
                $dose = Dose::find($cart->dose_id);
                if ($dose && $dose->product_id == $cart->product->id) {
                    $originalPrice = $dose->price;
                    Log::info('Dose Applied', [
                        'dose_id'     => $cart->dose_id,
                        'dose_price'  => $originalPrice,
                        'product_id'  => $cart->product->id,
                    ]);
                } else {
                    Log::warning('Dose Not Matched / Not Found', [
                        'dose_id'    => $cart->dose_id,
                        'product_id' => $cart->product->id,
                    ]);
                }
            }

            $subtotal += $originalPrice * $cart->quantity;

            // Prepare line items for BarterPay API (currently not sent, but kept as you wrote)
            $lineItems[] = [
                'product_data' => ['name' => $cart->product->title],
                'amount'       => $originalPrice * $cart->quantity,
            ];
        }

        // Calculate total tax
        $tax = Tax::first();
        $taxPercentage = $tax ? $tax->tax : 0;
        $taxAmount = $tax ? ($subtotal * $tax->tax / 100) : 0;

        // Add tax as separate line item for BarterPay
        if ($taxAmount > 0) {
            $lineItems[] = [
                'product_data' => ['name' => 'Tax (' . $tax->tax . '%)'],
                'amount'       => $taxAmount,
            ];
        }

        // Final total including tax
        $total = $subtotal + $taxAmount;

        Log::info('Checkout Amount Summary', [
            'user_id'        => $user->id,
            'subtotal'       => $subtotal,
            'tax_percentage' => $taxPercentage,
            'tax_amount'     => $taxAmount,
            'total'          => $total,
            'line_items'     => $lineItems,
        ]);

        if ($total <= 0) {
            Log::error('Invalid Total Amount', ['subtotal' => $subtotal, 'tax' => $taxAmount, 'total' => $total]);
            return response()->json(['status' => false, 'message' => 'Invalid total amount'], 422);
        }

        // Prepare transaction data for BarterPay API
        $transactionId = strtoupper(uniqid('TRANS_')); // Unique transaction ID
        $currency = 'USD'; // Currency code
        $amount = $total; // Total amount for transaction

        // BarterPay API URL and Headers
        // $barterPayUrl = "https://api.getbarterpay.com/api/pay/m-api/add-in-deposit-queue";
        //Real token
        // $token = '5n7cMRN9rEyTtRu7RltzhQ';

        //Test API
        $barterPayUrl = "https://test-api.getbarterpay.com/api/pay/m-api/add-in-deposit-queue";
        // Test Token
        $token = 'HlSQsHtykUKCYPfd8alkwA';


        $maskedToken = substr($token, 0, 4) . '****' . substr($token, -4);

        $headers = [
            'Content-Type: application/json',
            'X-SAO-Token: ' . $token,
        ];

        $data = [
            'TransactionId' => $transactionId,
            'Currency'      => $currency,
            'Amount'        => $amount,
        ];

        
        // Log API request to BarterPay (URL + payload + masked token)
        Log::info('BarterPay HIT -> Request Prepared', [
            'url'          => $barterPayUrl,
            'transactionId' => $transactionId,
            'currency'     => $currency,
            'amount'       => $amount,
            'token_masked' => $maskedToken,
            'user_id'      => $user->id,
        ]);

        // Make API request to BarterPay
        $ch = curl_init($barterPayUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        // Helpful timeouts
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);

        // --- Timing start
        $start = microtime(true);

        $response = curl_exec($ch); // Execute API call

        // --- Timing end
        $durationMs = round((microtime(true) - $start) * 1000, 2);

        // Collect curl info
        $curlErrNo  = curl_errno($ch);
        $curlErrMsg = curl_error($ch);
        $httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlInfo   = curl_getinfo($ch);

        // Raw response log (hit API response captured)
        Log::info('BarterPay HIT -> Raw Response', [
            'url'          => $barterPayUrl,
            'http_code'    => $httpCode,
            'duration_ms'  => $durationMs,
            'curl_errno'   => $curlErrNo,
            'curl_error'   => $curlErrMsg,
            'curl_info'    => $curlInfo,
            'raw_response' => $response,
        ]);

        // Error handling if cURL fails
        if ($response === false) {
            Log::error('BarterPay HIT -> cURL Failed', [
                'url'         => $barterPayUrl,
                'http_code'   => $httpCode,
                'duration_ms' => $durationMs,
                'curl_errno'  => $curlErrNo,
                'curl_error'  => $curlErrMsg,
            ]);
            curl_close($ch);
            return response()->json(['status' => false, 'message' => 'Failed to connect to BarterPay API.'], 500);
        }

        // Decode the JSON response
        $responseData = json_decode($response, true);

        // Decoded response log (JSON parse result)
        Log::info('BarterPay HIT -> Decoded Response', [
            'url'          => $barterPayUrl,
            'http_code'    => $httpCode,
            'decoded'      => $responseData,
            'json_error'   => json_last_error(),
            'json_message' => json_last_error_msg(),
        ]);

        curl_close($ch);

        // If responseData is null or not as expected, return an error
        if (!$responseData) {
            Log::error('Invalid API Response / Invalid JSON', [
                'url'          => $barterPayUrl,
                'http_code'    => $httpCode,
                'raw_response' => $response,
                'json_error'   => json_last_error(),
                'json_message' => json_last_error_msg(),
            ]);
            return response()->json(['status' => false, 'message' => 'Invalid response from BarterPay API.'], 500);
        }

        // Check for successful response
        if (isset($responseData['statusCode']) && (int)$responseData['statusCode'] === 200) {

            DB::beginTransaction();

            try {
                // Create the pending order
                $order = Order::create([
                    'user_id'        => $user->id,
                    'payment_id'     => null,
                    'order_number'   => 'ORD-' . strtoupper(uniqid()),
                    'subtotal'       => $subtotal,
                    'total_amount'   => $total,
                    'payment_status' => 'pending',
                    'status'         => 'pending',
                ]);

                Log::info('Order Created', [
                    'order_id'      => $order->id,
                    'order_number'  => $order->order_number,
                    'user_id'       => $user->id,
                    'transactionId' => $transactionId,
                ]);

                // Create OrderDetails with tax distribution
                foreach ($carts as $cart) {
                    $product = $cart->product;
                    $unitPrice = $product->price;

                    if ($cart->dose_id) {
                        $dose = Dose::find($cart->dose_id);
                        if ($dose && $dose->product_id == $product->id) {
                            $unitPrice = $dose->price;
                        }
                    }

                    $itemSubtotal = $unitPrice * $cart->quantity;
                    $itemTax = $taxPercentage > 0 ? ($itemSubtotal * $taxPercentage / 100) : 0;
                    $itemTotal = $itemSubtotal + $itemTax;

                    Log::info('Order Detail Created', [
                        'order_id'     => $order->id,
                        'product_id'   => $product->id,
                        'quantity'     => $cart->quantity,
                        'unit_price'   => $unitPrice,
                        'subtotal'     => $itemSubtotal,
                        'item_tax'     => $itemTax,
                        'total_price'  => $itemTotal,
                    ]);

                    \App\Models\OrderDetail::create([
                        'order_id'    => $order->id,
                        'product_id'  => $product->id,
                        'quantity'    => $cart->quantity,
                        'unit_price'  => $unitPrice,
                        'total_price' => $itemTotal,
                    ]);
                }

                DB::commit();

                Log::info('Transaction Success', [
                    'transactionId' => $transactionId,
                    'redirect_url'  => $responseData['redirectUrl'] ?? null,
                    'barterpay'     => $responseData,
                ]);

                return response()->json([
                    'status'      => true,
                    'message'     => 'Transaction created successfully.',
                    'PaymentUrl' => $responseData['redirectUrl'] ?? null,
                ], 200);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Order Creation Error', [
                    'transactionId' => $transactionId,
                    'error'         => $e->getMessage(),
                ]);

                return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
            }
        } else {
            // If BarterPay transaction fails, log the error response
            Log::error('BarterPay Error', [
                'transactionId' => $transactionId,
                'http_code'     => $httpCode,
                'barterpay'     => $responseData,
            ]);

            $msg = 'Unknown error';
            if (isset($responseData['message'])) {
                // Sometimes message is array, sometimes string
                $msg = is_array($responseData['message'])
                    ? implode(', ', $responseData['message'])
                    : (string)$responseData['message'];
            }

            return response()->json([
                'status'  => false,
                'message' => 'Transaction failed: ' . $msg,
            ], 500);
        }
    }
}
