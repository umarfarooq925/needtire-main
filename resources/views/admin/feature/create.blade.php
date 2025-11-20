@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="">Add New Feature Detail</h5>
                        <div>
                            <a href="{{ url('admin/feature-list') }}" class="btn btn-primary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mt-3">
            <div class="col-lg-6 col-md-6 order-1">
                <form action="{{ url('admin/store-feature') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card p-3">
                        <div class="form-group mt-3">
                            <label for="">Add Image</label>
                            <input type="file" class="form-control" name="image">
                            @error('image')
                                <div class="alert alert-danger">{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mt-3">
                            <label for="">Add Title</label>
                            <input type="text" class="form-control" name="title">
                            @error('title')
                                <div class="alert alert-danger">{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mt-3">
                            <label for="">Add Description</label>
                            <textarea name="description" class="form-control" id="" cols="30" rows="5"></textarea>
                            @error('description')
                                <div class="alert alert-danger">{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="text-center mt-2">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
