@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-4">All FAQ's Lists</h6>
                                <div>
                                    <a href="{{ url('admin/add-faq') }}" class="btn btn-outline-primary">
                                        <i class="fa fa-plus"></i> Add New FAQ's
                                    </a>
                                </div>
                            </div>
                            @include('flash-messages')
                            <div class="table-responsive mt-3">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">FAQ's slug</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($faq as $item)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            <th scope="row">{{ $item->title }}</th>
                                            <th scope="row">{{ $item->slug }}</th>
                                            <td>
                                                @if ($item->status == 1)
                                                    <span class="badge bg-label-success me-1">Active</span>
                                                    @else
                                                    <span class="badge bg-label-danger me-1">Deactive</span>

                                                @endif
                                            </td>


                                            <td>
                                                <a href="{{ url('/admin/edit-faq') }}/{{ $item->slug }}" class="btn btn-outline-info">Edit</a>
                                                @if ($item->status == 1)
                                                    <a href="{{ url('/admin/delete-faq') }}/{{ $item->slug }}" class="btn btn-outline-danger">Delete</a>
                                                    @else
                                                    <a href="{{ url('/admin/delete-faq') }}/{{ $item->slug }}" class="btn btn-outline-success">Publish</a>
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


