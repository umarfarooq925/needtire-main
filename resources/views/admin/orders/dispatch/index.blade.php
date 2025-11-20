@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">All Orders</h6>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Order Date</th>
                                        <th>Order No.</th>
                                        <th scope="col">Tracking No.</th>
                                        <th scope="col">Shipping Method</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($orders as $order)
                                        <tr>
                                            <th scope="row">{{ $order->id }}</th>
                                            <td>{{ date('d-m-y',strtotime($order->created_at)) }}</td>
                                            <td>{{ $order->order_no }}</td>
                                            <td>
                                                {{ $order->tracking_no }}
                                            </td>
                                            <td>
                                                {{ $order->shiping_method }}
                                            </td>
                                            <td>
                                                    <button class="btn btn-success">
                                                        <i class="fas fa-receipt"></i> Dispatched
                                                    </button>
                                            </td>
                                            <td class="actions" data-th="">
                                                <div class="">
                                                    <a href="{{ url('admin/dispatch-order-view') }}/{{ $order->id }}" class="btn btn-info text-white">
                                                        <i class='bx bx-info-circle'></i>
                                                    </a>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach


                                    </tbody>
                                </table>
{{--                                {{ $orders->links() }}--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


@endsection
