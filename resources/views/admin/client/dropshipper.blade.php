@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <h5 class="card-header">All Dropshippers List</h5>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Number</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($dropshippers as $dropshipper )
                                <tr>
                                    <td>{{ $dropshipper->id }}</td>
                                    <td>{{ $dropshipper->first_nmae }} {{ $dropshipper->last_name }}</td>
                                    <td>
                                        {{ $dropshipper->number }}
                                    </td>
                                    <td>
                                        {{ $dropshipper->email }}
                                    </td>
                                    <td><span class="badge bg-label-danger me-1">Deactive</span></td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown"><i
                                                    class="bx bx-dots-vertical-rounded"></i></button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item text-primary" href="javascript:void(0);"><i
                                                        class="bx bx-edit-alt me-1"></i> Activate</a>
                                                <a class="dropdown-item" href="javascript:void(0);"><i
                                                        class="bx bx-trash me-1"></i> Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="text-end mt-4 mb-4">
                            {{ $dropshippers->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
