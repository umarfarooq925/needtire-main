@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-header">Add Brand Image</h5>
                        <div>
                            <a href="{{ url('admin/brand-list') }}" class="btn btn-primary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mt-3">
            <div class="col-lg-6 col-md-6 order-1">
                <form action="{{ url('admin/store-brand-image') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card p-3">
                        {{-- @include('flash-messages') --}}
                        <div class="form-group">
                            <input type="hidden" name="brand_id" value="{{ $brand->id }}">
                            <label for="">Brand Name</label>
                            <input type="" readonly name="" class="form-control" value="{{ $brand->name }}" id="">
                        </div>
                        <div class="form-group mt-3">
                            <label for="">Add Brand Image</label>
                            <input type="file" class="form-control" name="image">
                            @error('image')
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
