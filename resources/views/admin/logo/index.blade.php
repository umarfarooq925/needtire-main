@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="">All Logos List</h5>
                        <div>
                            <a href="{{ url('admin/add-logo') }}" class="btn btn-primary">Add Logo</a>
                        </div>
                    </div>
                    @include('flash-messages')
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Logo</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($logos as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td><img src="{{ asset('storage/'.$item->logo_img) }}" alt=""></td>
                                        <td>
                                            @if($item->is_published == 'Yes')
                                            <a href="#"
                                                class="badge bg-label-success me-1">
                                                Published
                                            </a>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ url('admin/delete-logo') }}/{{ $item->id }}" class="badge bg-label-danger me-1">
                                                <i class='bx bx-trash'></i>
                                            </a>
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
@endsection
