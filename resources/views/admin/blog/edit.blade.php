@extends('layouts.admin_layout')

@section('content')

    <div class="">
        <div class="container-fluid pt-4 px-4">
            <div class="rounded h-100 p-4">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <div class="card">
                            <div class="card-header">
                                <h4>
                                    Add Blog Post
                                </h4>
                            </div>
                            @include('flash-messages')
                            <div class="card-body">
                                <form action="{{ url('admin/update-blog') }}/{{ $blog->slug }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="">Select Post Category</label>
                                        <select class="form-select" name="blog_category_id" aria-label="Default select example">
                                            <option></option>
                                            @foreach ($category as $item )
                                                <option value="{{ $item->id }}" {{ $blog->blog_category_id == $item->id ? 'selected' : '' }}>{{ $item->category_name }}</option>
                                            @endforeach
                                          </select>
                                        @error('blog_category_id')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Add Post Title</label>
                                        <input type="text" class="form-control" value="{{ $blog->title }}" name="title">
                                        @error('title')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="">Add Thumbnail</label>
                                        <br>
                                        <img src="{{ url('storage') }}/{{ $blog->thumbnail }}" alt="" class="mb-3" style="width: 30%">
                                        <input type="file" class="form-control" name="thumbnail">
                                        @error('thumbnail')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-3">
                                        <div>
                                            <label class="form-label" for="validationTooltip03">Add Tags (Optional)</label>
                                        </div>
                                        <input type="text" readonly class="form-control mb-2" value="{{ $blog->meta_keywords }}">
                                        <select class="form-control multiOptionstags" name="meta_keywords[]" multiple="multiple">
                                            <option selected="selected">Category</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3 position-relative">
                                            <label class="form-label" for="validationTooltip03">Meta Description (Optional)</label>
                                            <textarea name="meta_description" id="" class="form-control" cols="30" rows="5">{{ $blog->meta_description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3 position-relative">
                                            <label class="form-label" for="validationTooltip03">Post Body</label>
                                            <textarea name="body" id="editor" class="form-control" cols="30" rows="5">
                                                @php
                                                    $detailDescription = html_entity_decode($blog->body);
                                                    echo $detailDescription;
                                                @endphp
                                            </textarea>
                                        </div>
                                        @error('body')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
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
@include('admin.blog.js.index')
<script>
    $(".multiOptionstags").select2({
    tags: true,
    tokenSeparators: [',', ' ']
})

</script>
@endsection
