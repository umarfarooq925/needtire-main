@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="rounded h-100 p-4">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h4>
                                    Add New Coupan
                                </h4>
                            </div>
                            @include('flash-messages')
                            <div class="card-body">
                                <form action="{{ url('admin/add-coupan-store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="">Select Tire MPN number</label>
                                        <select class="form-select js-example-basic-single form-control" name="product_id" aria-label="Default select example">
                                            <option selected value="">Open this select menu</option>
                                            @foreach ($products as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                          </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Add Coupan Name</label>
                                        <input type="text" class="form-control" name="coupan_name">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Add Coupan Image</label>
                                        <input type="file" class="form-control" name="coupan_image">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Add Coupan Discount Price (In Percentage or Flat Price)</label>
                                        <input type="number" class="form-control" name="coupan_discount_price">
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-block btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
             </div>
        </div>

    </div>


@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>
@endsection
