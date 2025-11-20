@extends('layouts.web_layout')


@section('content')
    <section class="pt-5 pb-5" style="margin-top: 135px;">
        <div class="container">
            <div class="row w-100">
                <div class="col-lg-12 col-md-12 col-12">
                    <h3 class="display-5 mb-2 text-center">My Orders List</h3>
                    <p class="mb-5 text-center">
                        <i class="text-info font-weight-bold" style="color: #ff5400!important;"></i> Items in Your Order List
                    </p>
                    <div class="row">
                        <div class="col-md-12">
                            <table id="shoppingCart" class="table">
                                <thead>
                                    <tr>
                                        <th>Order Date</th>
                                        <th>Order Number</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Tracking Number</th>
                                        <th>Shiping Method</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>
                                                <h5>
                                                    {{ date('d-m-y', strtotime($order->created_at)) }}
                                                </h5>
                                            </td>
                                            <td data-th="Product">
                                                <div class="row">
                                                    <div class="col-md-9 text-left mt-sm-2">
                                                        <h4>{{ $order->order_no }}</h4>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <h3>
                                                    {{ $order->price }}
                                                </h3>
                                            </td>

                                            <td>
                                                @if ($order->status == 0)
                                                    <button class="btn btn-white border-secondary bg-danger btn-md mb-2">
                                                        <i class="fas fa-sync"></i> Pending
                                                    </button>
                                                @elseif($order->status == 1)
                                                    <button class="btn btn-white border-secondary bg-gray-100 btn-md mb-2">
                                                        <i class="fas fa-receipt"></i> Received
                                                    </button>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $order->tracking_no }}
                                            </td>
                                            <td>
                                                {{ $order->shiping_method }}
                                            </td>
                                            <td class="actions" data-th="">
                                                <div class="">
                                                    <a href="{{ url('/view-order') }}/{{ $order->id }}"
                                                        class="btn btn-white border-secondary btn-md mb-2">
                                                        <i class="fas fa-info-circle"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                </tbody>
                                @endforeach

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
