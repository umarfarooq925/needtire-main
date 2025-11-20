@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="">Add New Logo</h5>
                        <div>
                            <a href="{{ url('admin/lago-list') }}" class="btn btn-primary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mt-3">
            <div class="col-lg-6 col-md-6 order-1">
                <form action="{{ url('admin/store-logo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card p-3">
                        <div class="form-group mt-3">
                            <label for="">Select Logo Area</label>
                            <select class="form-select" name="area" aria-label="Default select example">
                                <option selected>Open this select menu</option>
                                <option value="header">Header</option>
                                <option value="footer">Footer</option>
                              </select>
                              @error('area')
                                <div class="alert alert-danger">{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mt-3">
                            <label for="">Add Your Logo</label>
                            <input type="file" class="form-control" name="logo_img">
                            @error('logo_img')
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
