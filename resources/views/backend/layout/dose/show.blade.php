@extends('backend.master')

@section('title', 'Product Details')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('product.index') }}">Product</a></li>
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
                    <h1 class="text-center">Product Details</h1>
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
                                <th>Status</th>
                                <td>{{ ucfirst($data->status ?? 'N/A') }}</td>
                            </tr>
                            <tr>
                                <th>Title</th>
                                <td>{{ $data->title ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td>{{ $data->category->title ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{!! $data->description ?? 'N/A' !!}</td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td>{{ $data->price ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Quantity</th>
                                <td>{{ $data->quantity ?? 'N/A' }}</td>
                            </tr>
                            <!-- Display Doses if available -->
                            @if ($data->doses->count() > 0)
                                <tr>
                                    <th>Doses</th>
                                    <td>
                                        <ul>
                                            @foreach ($data->doses as $dose)
                                                <li>{{ $dose->mg }} mg - ${{ $dose->price }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <th>Doses</th>
                                    <td>No doses available</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('product.index') }}" class="btn btn-primary">Back</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
