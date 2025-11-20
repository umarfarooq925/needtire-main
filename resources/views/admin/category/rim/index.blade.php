@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-4">All Ratio Categories</h6>
                                <div>
                                    <a href="{{ url('admin/add-category-rim') }}" class="btn btn-outline-primary">
                                        <i class="fa fa-plus"></i> Add Ratio Category
                                    </a>
                                </div>
                            </div>
                            @include('flash-messages')
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Category Name</th>
                                        <th scope="col">Category Width</th>
                                        <th scope="col">Category Ratio</th>
                                        <th scope="col">Category Rim</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($categoryRim as $item)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>
                                                {{ $item->category->category }}
                                            </td>
                                            <td>{{ $item->categoryWidth->category_width }}</td>
                                            <td>{{ $item->categoryRatio->category_ratio }}</td>
                                            <td>{{ $item->category_rim }}</td>
                                            <td>
                                                {{-- <a href="{{ url('/admin/edit-category-ratio') }}/{{ $item->id }}" class="btn btn-outline-info">Edit</a> --}}
                                                <a href="{{ url('/admin/delete-category-rim') }}/{{ $item->id }}" class="btn btn-outline-danger">Delete</a>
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
