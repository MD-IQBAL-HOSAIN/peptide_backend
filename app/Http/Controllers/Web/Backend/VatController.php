<?php

namespace App\Http\Controllers\Web\Backend;

use Exception;
use App\Models\Tax;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class VatController extends Controller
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
            $data = Tax::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('tax', function ($data) {
                    $tax = $data->tax ?? 'N/A';
                    return $tax;
                })

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group"        aria-label="Basic example">
                          <button type="button" class="btn btn-primary fs-14 text-white edit-icn" title="Edit"
                              data-id="' . $data->id . '"
                          data-tax="' . $data->tax . '">
                          <i class="mdi mdi-pencil"></i>
                        </button>
                     </div>';
                })
                ->rawColumns(['tax', 'action'])
                ->make();
        }
        return view("backend.layout.tax.index");
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'tax' => 'required|numeric',
            'id' => 'required|exists:taxes,id',
        ]);

        $tax = Tax::findOrFail($request->id);
        $tax->tax = $request->tax;
        $tax->save();

        return redirect()->route('vat.index')->with('t-success', 'Tax updated successfully');
    }
}
