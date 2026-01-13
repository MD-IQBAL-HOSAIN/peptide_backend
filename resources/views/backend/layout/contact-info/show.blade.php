@extends('backend.master')

@section('title', 'Contact Info Page Details')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Contact Info Page</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card box-shadow-0">
                <div class="card-body">
                    <h1 class="text-center">Details Page</h1>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Image</th>
                                <td>
                                    @if ($data->image)
                                        <img src="{{ asset($data->image) }}" alt="Researcher Image"
                                            style="max-width: 200px;">
                                    @else
                                        <img src="{{ asset('frontend/no-image.jpg') }}" alt="No Image"
                                            style="max-width: 100px;">
                                    @endif
                                </td>

                            </tr>
                            <tr>
                                <th>Title</th>
                                <td>
                                     {!! $data->title ?? 'N/A' !!}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('contact-us.header.edit') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
