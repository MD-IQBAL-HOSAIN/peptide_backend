<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\Order;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class OrderInfoController extends Controller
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
            $data = Order::with('user','orderDetails.product')
            ->whereNotIn('payment_status', ['pending'])
            ->latest()
            ->get();
            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('name', function ($data) {
                    $name = $data->user->name ?? 'N/A';
                    return $name;
                })
                ->addColumn('order_number', function ($data) {
                    $order_number = $data->order_number ?? 'N/A';
                    return $order_number;
                })
                ->addColumn('subtotal', function ($data) {
                    $subtotal = $data->subtotal ?? 'N/A';
                    return $subtotal;
                })
                ->addColumn('total_amount', function ($data) {
                    $total_amount = $data->total_amount ?? 'N/A';
                    return $total_amount;
                })
                ->addColumn('payment_status', function ($data) {
                    $payment_status = $data->payment_status ?? 'N/A';
                    return $payment_status;
                })
                ->addColumn('status', function ($data) {
                    $status = $data->status ?? 'N/A';
                    return $status;
                })

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('order-info.show', ['id' => $data->id]) . '" type="button" class="btn btn-warning fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-eye"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['name', 'order_number', 'subtotal', 'total_amount', 'payment_status', 'status', 'action'])
                ->make(true);
        }
        return view("backend.layout.order.index");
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

            $data = Order::with('user.shippingInfos','orderDetails.product')->findOrFail($id);

            // Pass the data to the view
            return view('backend.layout.order.show', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('order-info.index')->with('t-error', 'Order data not found!');
        }
    }
}
