@extends('layouts.app')

@section('head-content')
    @include('partials.title-meta', ['title' => 'Order Details'])
    @include('partials.head-css')
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">@lang('lang.Order Details')</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>@lang('lang.Product ID')</th>
                                                <th>@lang('lang.Quantity')</th>
                                                <th>@lang('lang.Product')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->orderDetails as $orderDetail)
                                                <tr>
                                                    <td>{{ $orderDetail->product_id }}</td>
                                                    <td>{{ $orderDetail->qty }}</td>
                                                    <td>{{ $orderDetail->product->name }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="order-summary">
                                    <p><strong>@lang('lang.Order Status'): </strong>{{ $order->status_text }}</p>
                                    {{-- @if ($order->shipped_at_formatted)
                                        <p><strong>@lang('lang.Shipped At'): </strong>{{ $order->shipped_at_formatted }}</p>
                                    @endif
                                    @if ($order->received_at_formatted)
                                        <p><strong>@lang('lang.Received At'): </strong>{{ $order->received_at_formatted }}</p>
                                    @endif --}}

                                    <p><strong>@lang('lang.customer name'): </strong>{{ optional($order->user)->name }}</p>
                                    <p><strong>@lang('lang.customer phone'): </strong>{{ optional($order->user)->phone }}</p>
                                    <p><strong>@lang('lang.Order Total'): </strong>{{ $order->total }}</p>
                                    <p><strong>@lang('lang.Order Status'): </strong>{{ $order->status }}</p>
                                    <p><strong>@lang('lang.Created At'): </strong>{{ $order->created_at->format('d M, Y') }}</p>
                                    <p><strong>@lang('lang.Subtotal'): </strong>{{ $order->subtotal }}</p>
                                    <p><strong>@lang('lang.Discount'): </strong>{{ $order->discount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
