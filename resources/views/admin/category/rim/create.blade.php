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
                                <form action="{{ url('admin/add-category-rim-store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="">Select Category</label>
                                        <select class="form-select" name="category_id" id="categoryID" aria-label="Default select example">
                                            <option >Select Category</option>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->id }}">{{ $item->category }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Select Category Width</label>
                                        <select class="form-select" name="category_width_id" id="getWidth" aria-label="Default select example">
                                            <option >Select Category Width</option>
                                            {{-- @foreach ($categoryWidth as $item)
                                                <option value="{{ $item->id }}">{{ $item->category_width }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Select Category Ratio</label>
                                        <select class="form-select" name="category_ratio_id"  id="getRatio" aria-label="Default select example">
                                            <option >Select Category Ratio</option>
                                            {{-- @foreach ($categoryRatio as $item)
                                                <option value="{{ $item->id }}">{{ $item->category_ratio }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="">Add Category Rim</label>
                                        <input type="text" class="form-control" name="category_rim">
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

@section('script')
    @include('admin.category.rim.js.index');

@endsection
