@extends('layouts.web_layout')

@section('content')
    <!-- main-area -->
    <main class="mt-70">

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area breadcrumb-bg" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>Our Latest News</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Blogs</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->

        <!-- inventory-list-area -->
        <section class="inventory-list-area gray-lite-bg pt-120 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    
                        <div class="col-xl-8 col-lg-7 col-md-8">
                            @foreach ($blogs as $item) 
                            <div class="blog--post mb-40">
                                <div class="blog--post--thumb">
                                    <a href="{{ url('blog') }}/{{ $item->slug }}"> <img src="{{ url('storage') }}/{{ $item->thumbnail }}" alt=""></a>
                                </div>
                                <div class="blog--post--content">
                                    <div class="blog--post--tag">
                                        <span class="date">November 14, 2021</span>
                                    </div>
                                    <h2><a href="{{ url('blog') }}/{{ $item->slug }}">{{ $item->category->category_name }}</a></h2>
                                    <p>{{$item->title}}</p>
                                    {{-- <div class="blog--post--meta">
                                        <ul>
                                            <li class="avatar"><div class="thumb"><img src="img/blog/blog_post_avatar.png" alt=""></div><a href="#">Dani jeans</a></li>
                                            <li class="date"><span>Feb 17, 2021</span><span>3 Views</span></li>
                                            <li class="social">
                                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                <a href="#"><i class="fab fa-twitter"></i></a>
                                                <a href="#"><i class="fab fa-youtube"></i></a>
                                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                            </li>
                                        </ul>
                                    </div> --}}
                                </div>
                            </div>
                            @endforeach        
                        </div>        
                    
                    
                    <div class="col-xl-4 col-lg-5 col-md-9">
                        @include('layouts.web_include.sidebar')
                    </div>
                </div>
            </div>
        </section>
        <!-- inventory-list-area-end -->
    @endsection
