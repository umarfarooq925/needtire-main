@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-4">All Coupan Lists</h6>
                                <div>
                                    <a href="{{ url('admin/add-coupan') }}" class="btn btn-outline-primary">
                                        <i class="fa fa-plus"></i> Add New Coupan
                                    </a>
                                </div>
                            </div>
                            @include('flash-messages')
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Priduct MPN</th>
                                        <th scope="col">Coupan Image</th>
                                        <th scope="col">Coupan Name</th>
                                        <th scope="col">Coupan Discount Price</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($coupan as $item)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <th scope="row">{{ $item->product->name }}</th>
                                            <td>
                                                <img src="{{ url('storage') }}/{{ $item->coupan_image }}" alt="" class="w-50" >
                                            </td>
                                            <td>{{ $item->coupan_name }}</td>
                                            <td>{{ $item->coupan_discount_price }}%</td>
                                            <td>
                                                @if ($item->status == 1)
                                                    <p class="badge bg-label-success me-1">Actice</p>
                                                    @else
                                                    <p class="badge bg-label-danger me-1">Deactive</p>
                                                @endif
                                            </td>

                                            <td>
                                                {{-- <a href="{{ url('/admin/edit-category') }}/{{ $item->id }}" class="btn btn-outline-info">Edit</a> --}}
                                                @if ($item->status == 1)
                                                    <a href="{{ url('/admin/delete-coupan') }}/{{ $item->id }}" class="btn btn-outline-danger">Deactivate</a>
                                                    @else
                                                    <a href="{{ url('/admin/delete-coupan') }}/{{ $item->id }}" class="btn btn-outline-success">Activate</a>

                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


@endsection


