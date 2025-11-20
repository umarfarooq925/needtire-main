@extends('layouts.web_layout')


@section('content')




    <!-- main-area -->
    <main>

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area pb-5" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:200px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>{{ $category->category }}</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Search By {{ $category->category }} Tire Size</li>
                                </ol>
                            </nav>

                            @if (Session::has('message'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ Session::get('message') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->


        <!-- login-register-area -->
        <section class="login-register-area gray-lite pb-120">
            <div class="container">
                <div class="">
                    <div class="row no-gutters justify-content-center">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <form action="{{url('search-by-size')}}" class="car-search-form" method="POST">
                                                @csrf
                                                <div class="row align-items-end justify-content-center">
                                                    <div class="col-md-3">
                                                        <input type="hidden" name="category_id" id="category_id" value="{{ $category->category }}">
                                                        <select class="form-control" name="width" id="width">
                                                            <option value='0'>-- Select Width --</option>
                                                            @foreach ($width as $data)
                                                                <option value="{{ floatval($data->category_width)}}">{{ floatval($data->category_width)}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <select  class="form-control category_ratio" name="ratio" id="ratio">
                                                            <option value='0'>-- Select Ratio --</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <select  class="form-control" name="diameter" id="rims">
                                                            <option value='0'>-- Select Rim --</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button type="submit" class="btn">Search</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- login-register-area-end -->


    </main>
    <!-- main-area-end -->

@endsection
@section('script')
    @include('web.categoryDetail.js.index')
@endsection



