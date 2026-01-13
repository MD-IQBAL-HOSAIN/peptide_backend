<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\ContactUs;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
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
            $data = \App\Models\ContactUs::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('name', function ($data) {
                    $name = $data->name ?? 'N/A';
                    return $name;
                })
                ->addColumn('email', function ($data) {
                    $email = $data->email ?? 'N/A';
                    return $email;
                })
                ->addColumn('subject', function ($data) {
                    return Str::limit(($data->subject ?? 'N/A'), 50, '...');
                })
                ->addColumn('message', function ($data) {
                    return Str::limit(($data->message ?? 'N/A'), 50, '...');
                })

                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="' . route('contact-message.show', ['id' => $data->id]) . '" type="button" class="btn btn-warning fs-14 text-white edit-icn" title="Edit">
                                   <i class="mdi mdi-eye"></i>
                                </a>

                                 <a href="#" type="button" onclick="showDeleteConfirm(' . $data->id . ')" class="btn btn-danger fs-14 text-white delete-icn" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['name', 'email', 'subject', 'message', 'action'])
                ->make(true);
        }
        return view("backend.layout.contact-message.index");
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

            $data = ContactUs::findOrFail($id);

            // Pass the data to the view
            return view('backend.layout.contact-message.show', compact('data'));
        } catch (\Exception $e) {
            return redirect()->route('contact-message.index')->with('t-error', 'Contact message not found!');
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
            $data = ContactUs::findOrFail($id);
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
