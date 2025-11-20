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
                                    Add Blog Category
                                </h4>
                            </div>
                            @include('flash-messages')
                            <div class="card-body">
                                <form action="{{ url('admin/update-blog-category') }}/{{ $category->slug }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="">Add Category Name</label>
                                        <input type="text" class="form-control" value="{{ $category->category_name }}" name="category_name">
                                        @error('category_name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Add Category Image (Optional)</label>
                                        <br>
                                        <img src="{{ url('storage') }}/{{ $category->category_image }}" class="mb-3" alt="" >
                                        <input type="file" class="form-control" name="category_image">
                                    </div>
                                    <div class="form-group mb-3">
                                        <div>
                                            <label class="form-label" for="validationTooltip03">Add Tags (Optional)</label>
                                            <input type="text" readonly class="form-control mb-3" value="{{ $category->meta_keywords }}">
                                        </div>

                                        <select class="form-control multiOptionstags" name="meta_keywords[]" multiple="multiple">
                                            <option selected="selected">Category</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3 position-relative">
                                            <label class="form-label" for="validationTooltip03">Meta Description (Optional)</label>
                                            <textarea name="meta_description" id="" class="form-control" cols="30" rows="5">{{ $category->meta_description }}</textarea>
                                        </div>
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
<script>
    $(".multiOptionstags").select2({
    tags: true,
    tokenSeparators: [',', ' ']
})

</script>
@endsection
