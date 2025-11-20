@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <div class="card-header d-flex justify-content-between">
                    <h5 class="">All Brnad Items &nbsp;&nbsp;&nbsp;  <span class="text-red">{{ $items->count()}}</span></h5>
                    <div>
                        <a href="{{ url('admin/brand-list') }}" class="btn btn-primary">Back</a>
                    </div>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Brand Name</th>
                                    <th>Product Name</th>
                                    <th>QTY</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($items as $item )
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->brand->name }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>${{ $item->price }}</td>
                                    {{-- <td>
                                        <img src="#" alt="brand Image">
                                    </td> --}}
                                    {{-- <td>
                                        <a href="{{ url('admin/brand-items') }}/{{ $brand->id }}" class="badge bg-label-primary me-1">
                                            <i class='bx bxs-low-vision'></i> Click To see Details
                                        </a>
                                    </td> --}}
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="text-end mt-4 mb-4">
                            {{ $items->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
