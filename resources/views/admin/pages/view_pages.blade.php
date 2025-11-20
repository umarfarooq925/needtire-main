@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="">All Pages List</h5>
                        <div>
                            <a href="{{ url('admin/storepage') }}" class="btn btn-primary">Add Page</a>
                        </div>
                    </div>
                    @include('flash-messages')
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Sr #</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                            @foreach($page_list as $rows)
                                <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$rows->slug}}</td>
                                <td>{{$rows->status}}</td>
                                <td><a href="{{route('update.page' , ['page_id' => $rows->id])}}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a></td>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
