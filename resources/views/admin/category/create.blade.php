@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="rounded h-100 p-4">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h4>
                                    Add Category
                                </h4>
                            </div>
                            @include('flash-messages')
                            <div class="card-body">
                                <form action="{{ url('admin/add-category-store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="">Add Category Name</label>
                                        <input type="text" class="form-control" name="category">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Add Category Image</label>
                                        <input type="file" class="form-control" name="image">
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-block btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
             </div>
        </div>

    </div>


@endsection
