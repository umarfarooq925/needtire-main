@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-4">All Items</h6>
                                <div>
                                    <a href="{{ url('admin/rim-add') }}" class="btn btn-outline-primary">
                                        Aadd Title
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Rim</th>
                                        <th scope="col">Ratio</th>
                                        <th scope="col">Width</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($rim as $item)
                                        <tr>
                                            <th scope="row">{{ $item->id }}</th>
                                            <td>{{ $item->width->width }}</td>
                                            <td>{{ $item->ratio->ratio }}</td>
                                            <td>{{ $item->rim }}</td>
                                            <td>
                                                <a href="{{ url('/admin/rim-edit') }}/{{ $item->id }}" class="btn btn-outline-info">Edit</a>
                                                <a href="{{ url('/admin/rim-delete') }}/{{ $item->id }}" class="btn btn-outline-danger">Delete</a>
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
