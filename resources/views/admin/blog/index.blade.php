@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <div class="bg-light rounded h-100 p-4">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-4">All Categories</h6>
                                <div>
                                    <a href="{{ url('admin/add-blog') }}" class="btn btn-outline-primary">
                                        <i class="fa fa-plus"></i> Add Blog Post
                                    </a>
                                </div>
                            </div>
                            @include('flash-messages')
                            <div class="table-responsive mt-3">
                                <table class="table" id="blogPost">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Category Name</th>
                                        <th scope="col">Blog Title</th>
                                        <th scope="col" style="widht:88px !important">Thumbnail</th>
                                        <th>Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($blog as $item)
                                        <tr>
                                            <td scope="row">{{ $item->id }}</td>
                                            <td>
                                                {{ $item->category->category_name }}
                                            </td>
                                            <td>{{ $item->title }}</td>
                                            <td style="widht:88px !important">
                                                <img src="{{ url('storage') }}/{{ $item->thumbnail }}" alt="" style="width: 20%">
                                            </td>

                                            <td>
                                                @if($item->status == 1)
                                                    <span class="badge bg-label-primary me-1">Active</span>
                                                    @else
                                                    <span class="badge bg-label-danger me-1">Deactive</span>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="{{ url('/admin/edit-blog') }}/{{ $item->slug }}" class="btn btn-outline-info">Edit</a>
                                                @if($item->status == 1)
                                                    <a href="{{ url('/admin/delete-blog') }}/{{ $item->slug }}" class="btn btn-outline-danger">Delete</a>
                                                    @else
                                                    <a href="{{ url('/admin/delete-blog') }}/{{ $item->slug }}" class="btn btn-outline-success">Publish</a>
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

@section('script')
<script>
    $(document).ready(function() {
    $('#blogPost').DataTable()
})
</script>
@endsection
