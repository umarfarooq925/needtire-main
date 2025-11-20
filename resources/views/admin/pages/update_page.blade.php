@extends('layouts.admin_layout')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12 col-md-12 order-1">
                <div class="card p-3">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="">Update Page</h5>
                        <div>
                            <a href="{{ url('admin/custompages') }}" class="btn btn-primary">Back</a>
                        </div>
                    </div>
                    <div class="card-body">

                        <form action="{{ url('admin/updatepage') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                            <div class="row justify-content-center mt-3">

                                <div class="col-md-6 col-lg-6 col-sm-12">
                                    <div class="form-group mt-3">
                                        <label for="">Title</label>
                                       <input type="text" value="{{$page->title}}" name="title" readonly placeholder="Title" class="form-control form-control-sm">
                                        @error('title')
                                            <div class="alert alert-danger">{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-sm-12">
                                    <div class="form-group mt-3">
                                        <label for="">Slug</label>
                                       <input type="text" value="{{$page->slug}}" name="slug" readonly placeholder="Slug" class="form-control form-control-sm">
                                        @error('slug')
                                            <div class="alert alert-danger">{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 col-lg-12 col-sm-12">
                                    <div class="form-group mt-3">
                                        <label for="">Meta Tags</label>
                                        <select class="form-control form-control-sm multiOptionstags" name="meta_tags[]" placeholder="Meta Tags" multiple="multiple">

                                        </select>
                                        @error('meta_tags')
                                            <div class="alert alert-danger">{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 col-lg-12 col-sm-12">
                                    <div class="form-group mt-3">
                                        <label for="">Meta Description</label>
                                       <textarea type="text" name="meta_description" placeholder="Meta Description" class="form-control form-control-sm"> {{$page->meta_description}} </textarea>
                                        @error('meta_description')
                                            <div class="alert alert-danger">{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 col-lg-12 col-sm-12">

                                    <div class="form-group mt-3">
                                        <label for="">Thumbnail</label>
                                        <input type="file" class="form-control form-control-sm" name="thumbnail">
                                        @error('thumbnail')
                                            <div class="alert alert-danger">{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 col-lg-12 col-sm-12">

                                    <div class="form-group mt-3">
                                        <label for="">Page Body</label>
                                        <textarea type="text" class="form-control form-control-sm" name="page_body" id="editor">
                                        @php
                                            $page_body = html_entity_decode($page->body);
                                        echo $page_body;
                                    @endphp
                                    </textarea>
                                        @error('page_body')
                                            <div class="alert alert-danger">{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                    <div class="mt-4">
                                    <input type="hidden" name="page_id" value="{{$page->id}}">
                                        <button type="submit" class="btn btn-primary float-right">Update</button>
                                    </div>
                            </div>

                        </form>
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
