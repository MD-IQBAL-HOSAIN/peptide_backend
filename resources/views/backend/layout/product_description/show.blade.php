@extends('backend.master')

@section('title', 'Product Description')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('description.index') }}">Product Description</a></li>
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
                    <h1 class="text-center">Product Descriptions Details</h1>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Description Image</th>
                                <td>
                                    @if ($data->image_one)
                                        <img src="{{ asset($data->image_one) }}" alt="Image One" style="max-width: 200px; max-height: 100px;">
                                    @endif
                                    @if ($data->image_two)
                                        <img src="{{ asset($data->image_two) }}" alt="Image Two" style="max-width: 200px; max-height: 100px;">
                                    @endif
                                    @if ($data->image_three)
                                        <img src="{{ asset($data->image_three) }}" alt="Image Two" style="max-width: 200px; max-height: 100px;">
                                    @endif
                                    @if ($data->image_four)
                                        <img src="{{ asset($data->image_four) }}" alt="Image Two" style="max-width: 200px; max-height: 100px;">
                                    @endif
                                    @if (!$data->image_one && !$data->image_two && !$data->image_three && !$data->image_four)
                                        <img src="{{ asset('frontend/no-image.jpg') }}" alt="No Image"
                                            style="max-width: 100px;">
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Short Description</th>
                                <td>{!! $data->product->description ?? 'N/A' !!}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>{{ ucfirst($data->product->status ?? 'N/A') }}</td>
                            </tr>
                            <tr>
                                <th>Product Name</th>
                                <td>{{ $data->product->title ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Product Image</th>
                                <td>
                                    @if ($data->product->image)
                                        <img src="{{ asset($data->product->image) }}" alt="Product Image"
                                            style="max-width: 200px;">
                                    @else
                                        <img src="{{ asset('frontend/no-image.jpg') }}" alt="No Image"
                                            style="max-width: 100px;">
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td>{{ $data->product->category->title ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Descriptions Title</th>
                                <td>{{ $data->title ?? 'N/A' }}</td>
                            <tr>
                                <th>Details Description</th>
                                <td>{!! $data->description ?? 'N/A' !!}</td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td>{{ $data->product->price ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Quantity</th>
                                <td>{{ $data->product->quantity ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Doses</th>
                                <td>
                                    @if ($data->product->doses->count() > 0)
                                        <ul>
                                            @foreach ($data->product->doses as $dose)
                                                <li>{{ $dose->mg }} mg - ${{ $dose->price }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        No doses available
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('description.index') }}" class="btn btn-primary">Back</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
