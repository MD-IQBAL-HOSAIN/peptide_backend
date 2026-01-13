@extends('backend.master')

@section('title', 'Order Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Order Details</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('order-info.index') }}">Orders</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Order Information -->
    <div class="col-lg-12">
        <div class="card box-shadow-0 mb-4">
            <div class="card-body">
                <h4 class="mb-3 text-primary">🧾 Order Information</h4>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Order Number</th>
                            <td>{{ $data->order_number }}</td>
                        </tr>
                        <tr>
                            <th>Payment ID</th>
                            <td>{{ $data->payment_id ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Subtotal</th>
                            <td>${{ number_format($data->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Total Amount</th>
                            <td>${{ number_format($data->total_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Payment Status</th>
                            <td>
                                <span class="badge bg-{{ $data->payment_status == 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($data->payment_status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Shipping Status</th>
                            <td>
                                <span class="badge bg-info">{{ ucfirst($data->status) }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="col-lg-6">
        <div class="card box-shadow-0 mb-4">
            <div class="card-body">
                <h4 class="mb-3 text-primary">👤 Customer Information</h4>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Name</th>
                            <td>{{ $data->user->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $data->user->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $data->user->phone ?? 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Shipping Information -->
    <div class="col-lg-6">
        <div class="card box-shadow-0 mb-4">
            <div class="card-body">
                <h4 class="mb-3 text-primary">📦 Shipping Information</h4>
                @if($data->user && $data->user->shippingInfos->isNotEmpty())
                    @php $shipping = $data->user->shippingInfos->last(); @endphp
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Name</th>
                                <td>{{ $shipping->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $shipping->email ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $shipping->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Company Name</th>
                                <td>{{ $shipping->company_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $shipping->address ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>{{ $shipping->city ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>State</th>
                                <td>{{ $shipping->state ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Country</th>
                                <td>{{ $shipping->country ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Zip Code</th>
                                <td>{{ $shipping->zip_code ?? 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No shipping information available.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Ordered Products -->
    <div class="col-lg-12">
        <div class="card box-shadow-0">
            <div class="card-body">
                <h4 class="mb-3 text-primary">🛒 Ordered Products</h4>
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product Title</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data->orderDetails as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->product->title ?? 'N/A' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->unit_price, 2) }}</td>
                                <td>${{ number_format($item->total_price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted">No products found for this order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="col-lg-12 mt-3">
        <div class="d-flex justify-content-end">
            <a href="{{ route('order-info.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>
</div>
@endsection
