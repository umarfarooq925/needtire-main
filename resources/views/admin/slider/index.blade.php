@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-4">All Slider Lists</h6>
                                <div>
                                    <a href="{{ url('admin/add-slider') }}" class="btn btn-outline-primary">
                                        <i class="fa fa-plus"></i> Add New Slider
                                    </a>
                                </div>
                            </div>
                            @include('flash-messages')
                            <div class="table-responsive mt-3">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col" style="width:35%">Heading</th>
                                        <th scope="col">Slider Image</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($slider as $item)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <th scope="row">{{ $item->heading }}</th>
                                            <td>
                                                <img src="{{ url('storage') }}/{{ $item->slider_image }}" alt="" class="w-50" >
                                            </td>


                                            <td>
                                                {{-- <a href="{{ url('/admin/edit-category') }}/{{ $item->id }}" class="btn btn-outline-info">Edit</a> --}}
                                                <a href="{{ url('/admin/delete-slider') }}/{{ $item->id }}" class="btn btn-outline-danger">Delete</a>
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


