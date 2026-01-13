@extends('backend.master')

@section('title', 'Contact Us Message')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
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
                    <h1 class="text-center">Contact Us Message Details</h1>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Name</th>
                                <td>{{ $data->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>email
                                <td>{{ $data->email ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Subject</th>
                                <td>{{ $data->subject ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>message</th>
                                <td>{{ $data->message ?? 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('contact-message.index') }}" class="btn btn-primary">Back</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
