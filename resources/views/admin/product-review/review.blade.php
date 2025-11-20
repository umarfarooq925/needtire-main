@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <h5 class="card-header">All Brnads List</h5>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Id</th>
                                    <th>Product Name</th>
                                    <th>User Name</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($reviews as $review )
                                <tr>
                                    <td>{{ $review->id }}</td>
                                    <td>{{ $review->product->name }}</td>
                                    <td>
                                        {{ $review->user->first_name }}
                                    </td>
                                    <td>
                                        {{ $review->review }}
                                    </td>
                                    <td>
                                       @if($review->status == 0)
                                            <span class="badge bg-label-danger me-1">Deactive</span>
                                            @else
                                            <span class="badge bg-label-success me-1">Active</span>

                                       @endif
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown"><i
                                                    class="bx bx-dots-vertical-rounded"></i></button>
                                            <div class="dropdown-menu">
                                                <form action="{{ url('admin/comment-active') }}/{{ $review->id }}" method="POST">
                                                    @csrf
                                                    {{-- <a class="dropdown-item text-primary"  href=""><i
                                                        class="bx bx-edit-alt me-1"></i> Active</a> --}}
                                                        <button type="submit" class="dropdown-item text-primary"><i
                                                            class="bx bx-edit-alt me-1"></i> Active</button>
                                                </form>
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
                            {{ $reviews->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
