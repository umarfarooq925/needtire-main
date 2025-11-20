@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <h5 class="card-header">All Brands List</h5>
                    @include('flash-messages')
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Brand Name</th>
                                    <th>Brand Img</th>
                                    <th>See Items</th>
                                    <th>Add Brand Image</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($brands as $brand)
                                    <tr>
                                        <td>{{ $brand->id }}</td>
                                        <td>{{ $brand->name }}</td>
                                        <td>
                                            @if ($brand->BrandImage)
                                            <img src="{{ asset('storage/' . $brand->BrandImage->image) }}"
                                            alt="brand Image" class="w-50">
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ url('admin/brand-items') }}/{{ $brand->id }}"
                                                class="badge bg-label-primary me-1">
                                                <i class='bx bxs-low-vision'></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ url('admin/add-brand-image') }}/{{ $brand->id }}"
                                                class="badge bg-label-primary me-1">
                                                <i class='bx bx-upload'></i>
                                            </a>
                                            <a href="{{ url('admin/brand-image') }}/{{ $brand->id }}" class="badge bg-label-danger me-1">
                                                <i class='bx bx-trash'></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="text-end mt-4 mb-4">
                            {{ $brands->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
