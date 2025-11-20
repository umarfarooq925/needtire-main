@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                <div class="col-md-7">
                    <div class="card shadow">
                        <div class="card-header text-white bg-primary">
                            Address Details for Shipping
                        </div>
                        <div class="card-body">
                            <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">First Name</label>
                                            <input type="text"  class="form-control" value="{{ $orders->first_name }}" name="first_name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Last Name</label>
                                            <input type="text"  class="form-control" name="last_name" value="{{ $orders->last_name }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Country</label>
                                            <input type="text"  class="form-control" name="country" value="{{ $orders->country }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">City</label>
                                            <input type="text"  class="form-control" name="city" value="{{ $orders->city }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">State Province</label>
                                            <input type="text"  class="form-control" name="state_province" value="{{ $orders->state_province }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Number</label>
                                            <input type="text"  class="form-control" name="number" value="{{ $orders->number }}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Address</label>
                                            <textarea name="st_address" id="" cols="30" rows="5"  class="form-control">{{ $orders->st_address }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for=""></label>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card shadow">
                        <div class="card-header text-white bg-primary">
                            Order Details
                        </div>

                        <div class="card-body">
                            <table class="table table-responsive">
                                <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>QTY</th>
                                    <th>Price</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = 0;
                                    @endphp
                                @foreach($orders->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->products->name }}</td>
                                        <td>{{ $item->prod_qty }}</td>
                                        <td>{{ $item->price }}</td>
                                        @php
                                            $total +=  $item->price * $item->prod_qty;
                                        @endphp
                                    </tr>
                                @endforeach
                                    <tr>
                                        <td></td>
                                        <td>Total Price:</td>
                                        <td> <h4>${{ $total }}</h4></td>
                                    </tr>
                                </tbody>

                            </table>

                            <form action="{{ url('admin/update-order') }}/{{ $orders->id }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group mt-3">
                                    <label for="">Add Shipping Method</label>
                                    <input type="text" class="form-control" name="shiping_method">
                                </div>
                                <div class="form-group mt-3">
                                    <label for="">Add Tracking Number</label>
                                    <input type="text" class="form-control" name="tracking_no">
                                </div>
                                <div class="form-group mt-3">
                                    <label for="">Add Status</label>
                                    <select class="form-select" name="order_status" aria-label="Default select example">
                                        <option {{ $orders->status == '0'? 'selected':'' }} value="0">Pending</option>
                                        <option {{ $orders->status == '1'? 'selected':'' }} value="1">Complete</option>
                                    </select>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-outline-primary btn-block mt-3">Update Order</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
