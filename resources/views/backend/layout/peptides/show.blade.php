@extends('backend.master')

@section('title', 'Citation Library Page Details')

@section('title', 'Citation Library Page Details')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Citation Library Page</a></li>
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
                            <!-- Code Row -->
                            <tr>
                                <th>Code</th>
                                <td>{{ $data->code ?? 'N/A' }}</td>
                            </tr>

                            <!-- Title Row -->
                            <tr>
                                <th>Title</th>
                                <td>{{ $data->title ?? 'N/A' }}</td>
                            </tr>

                            <!-- Subtitle Row -->
                            <tr>
                                <th>Subtitle</th>
                                <td>{{ $data->subtitle ?? 'N/A' }}</td>
                            </tr>

                            <!-- Serial No Row -->
                            <tr>
                                <th>Serial No</th>
                                <td>{{ $data->serial_no ?? 'N/A' }}</td>
                            </tr>

                            <!-- Button Text Row now use for View Source Url -->
                            <tr>
                                <th>View Source URL</th>
                                <td>{{ $data->button_text ?? 'N/A' }}</td>
                            </tr>

                            <!-- Year Row -->
                            <tr>
                                <th>Year</th>
                                <td>{{ $data->year ?? 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>


                    <div class="d-flex justify-content-end">
                        <a href="{{ route('peptides.header.edit') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
