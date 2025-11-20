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
                            <h2>All Type Of Tires</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">All Type Of Tires</li>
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
                <div class="inventory-meta-wrap mb-50">
                    <div class="row align-items-center">
                        <div class="col-xl-8 col-lg-7 col-md-6">
                            <div class="inventory-top-meta">
                                <ul>
                                    {{-- <li class="find">Total Tires Find : <span> --}}
                                            {{-- {{$count1}} --}}
                                        {{-- </span></li> --}}
                                    {{-- <li class="filter d-none d-lg-flex"> --}}
                                    {{-- <a href="#"><i class="flaticon-menu-1"></i></a> --}}
                                    {{-- <a class="active" href="#"><i class="flaticon-menu-3"></i></a> --}}
                                    {{-- </li> --}}
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5 col-md-6">
                            {{-- <form action="#" class="inventory-short-meta">
                                <label>Sort by :</label>
                                <select name="name" class="selected">
                                    <option value="">New Listed : Newest</option>
                                    <option value="">Old Listed : Oldest</option>
                                    <option value="">Price High to Low</option>
                                    <option value="">Price Low to High</option>
                                    <option value="">Most Popular</option>
                                </select>
                            </form> --}}
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-7 col-md-9">
                        
                            <div class="inventory-list-item">
                                <div class="row justify-content-center">
                                    <div class="col-12 p-4">
                                        <h1>Brand Partners</h1>
                                        <p class="">
                                            Pick your favorite American tire companies conveniently from our hundreds of brand partners with a single click. We bring you a large selection of quality tires, all in one place from popular tire manufacturing brands. Our brand partners include Michelin, Hankook, Pirelli, Yokohama, Bridgestone, and many others. Do not miss the opportunity to grab heavy discounts on our online tire sales. 
                                        </p>
                                    </div>
                                    @foreach ($brands as $item)
                                    <div class="col-lg-3 col-md-4 col-sm-6">    
                                        <div class="popular-selling-items">
                                            <a href="{{ url('brands-items') }}/{{ $item->brand_id }}"><img src="{{ asset('storage/' . $item->image) }}"
                                                alt="brand Image" class="w-100"></a> 
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>   
                    </div>
                    <div class="col-xl-4 col-lg-5 col-md-9">
                        @include('layouts.web_include.sidebar')
                    </div>
                </div>
            </div>
        </section>
        <!-- inventory-list-area-end -->
    @endsection
