@extends('layouts.web_layout')

@section('content')




    <div class="container mb-5 pb-5 pt-5">
        <!-- breadcrumb-area -->
        <section class="breadcrumb-area breadcrumb-bg" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>View Your Order Details</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">View Your Order Details</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header text-white" style="background: #ff5400">
                        Address Details for Shipping
                    </div>
                    <div class="card-body">
                        <form action="{{ url('place-order') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">First Name</label>
                                        <input type="text"  class="form-control" value="{{ Auth::user()->first_name }}" name="first_name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Last Name</label>
                                        <input type="text"  class="form-control" name="last_name" value="{{ Auth::user()->last_name }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Country</label>
                                        <input type="text"  class="form-control" name="country" value="{{ Auth::user()->country }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">City</label>
                                        <input type="text"  class="form-control" name="city" value="{{ Auth::user()->city }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">State Province</label>
                                        <input type="text"  class="form-control" name="state_province" value="{{ Auth::user()->state_province }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Number</label>
                                        <input type="text"  class="form-control" name="number" value="{{ Auth::user()->number }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Address</label>
                                        <textarea name="st_address" id="" cols="30" rows="5"  class="form-control">{{ Auth::user()->st_address }}</textarea>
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
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header text-white" style="background: #ff5400">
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
                                @foreach($data->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->products->item }}</td>
                                        <td>{{ $item->prod_qty }}</td>
                                        <td>{{ $item->price }}</td>
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
