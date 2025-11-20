@extends('layouts.web_layout')

@section('content')
    <!-- main-area -->
    <main>

        <!-- banner-area -->
        <section class="car-home-one-active">
            @foreach ($slider as $item)
            <div class="banner-area home-three-banner"
            data-background="{{ url('web-asset/web-img/slider/banner_bg02.jpg') }}">
            <div class="container-fluid custom-container">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="slider-content text-center">
                            <div class="banner-icon mb-25"><img src="" alt=""></div>
                            <div class="fact-area-title">{{ $item->badge_title }} <span class="left"></span><span
                                    class="right"></span></div>
                            <h2>{{ $item->heading }}</h2>
                            <p>{{ $item->paragraph }}</p>
                            <a href="#" class="btn">find it now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>  
            @endforeach
            
            {{-- <div class="banner-area home-three-banner"
                data-background="{{ url('web-asset/web-img/slider/banner_bg02.jpg') }}">
                <div class="container-fluid custom-container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-9">
                            <div class="slider-content text-center">
                                <div class="banner-icon mb-25"><img src="" alt=""></div>
                                <div class="fact-area-title">your trust our asset <span class="left"></span><span
                                        class="right"></span></div>
                                <h2>Find Perfect Car</h2>
                                <p>A car dealership, or vehicle local distribution, is a business</p>
                                <a href="#" class="btn">find it now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="banner-area home-three-banner"
                data-background="{{ url('web-asset/web-img/slider/banner_bg02.jpg') }}">
                <div class="container-fluid custom-container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-9">
                            <div class="slider-content text-center">
                                <div class="banner-icon mb-25"><img src="" alt=""></div>
                                <div class="fact-area-title">your trust our asset <span class="left"></span><span
                                        class="right"></span></div>
                                <h2>Find Perfect Car</h2>
                                <p>A car dealership, or vehicle local distribution, is a business</p>
                                <a href="#" class="btn">find it now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </section>
        <!-- banner-area-end -->

        <section class="car-search-area car-search-style-two pt-120">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="car-search-wrap">
                            <div class="small-title mb-20">
                                <h4><i class="flaticon-searching-car"></i> LOOKING FOR A <span>Tire? Then Select Tire
                                        Size</span></h4>
                            </div>
                            <div class="col-md-12 col-lg-12 col-xs-12  mt-4">
                                <nav>
                                    <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                                        <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab"
                                            href="#nav-home" role="tab" aria-controls="nav-home"
                                            aria-selected="true">Search Tires by size</a>
                                        <a class="nav-item nav-link" id="nav-profile-tab"
                                            data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile"
                                            aria-selected="false">Search Tires By Vehicle</a>

                                    </div>
                                </nav>
                                <div class="tab-content py-3 px-3 px-sm-0" id="nav-tabContent">
                                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                        aria-labelledby="nav-home-tab">
                                        <form action="{{ url('search-by-size') }}" class="car-search-form" method="POST">
                                            @csrf
                                            <div class="row align-items-end justify-content-center">
                                                <div class="col-md-3">
                                                    {{-- {{ dd(NT::getData()) }} --}}
                                                    <select class="form-control width" name="width"
                                                        onchange="getRatioListByWidth(event,this)">
                                                        <option value='0'>-- Select Width --</option>
                                                        @foreach (NT::getData()['width'] as $data)
                                                            <option value="{{ $data->width }}">{{ floatval($data->width) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <select name="ratio" class="form-control ratio"
                                                        onchange="getRimByRatio(event,this)">
                                                        <option value='0'>-- Select Ratio --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <select name="diameter" class="form-control" id="diameter">
                                                        <option value='0'>-- Select Rim --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <button type="submit" class="btn">Search</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                        aria-labelledby="nav-profile-tab">

                                        @include('web.component.search_by_vehicle')
                                    </div>

                                </div>

                            </div>
                            <div class="car-search-map-icon"><i class="flaticon-location"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- car-category-area -->
        <section class="car-category-area pt-120 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-7">
                        <div class="section-title text-center mb-70">
                            <h2 class="overlay-title">Browse Tire </h2>
                            <span class="sub-title">Tire Categories</span>
                            <h2 class="title">Browse by Tire Categories</h2>
                            <p class="mt-2">
                                Shop online by category and choose from a wide range of tires from popular tire companies of America and across the globe ranging from Michelin tires to Firestone, Bridgestone, or Yokohama, all at discount price. Get the best deals on wheels and tires from our wide selection of discount tires online to give your car the support it needs. 
                            </p>
                            <div class="line"><img src="img/images/title_line.png" alt=""></div>
                        </div>
                    </div>
                </div>
                <div class="row car-category-active">
                    @foreach ($categories as $item)
                        <div class="col">
                            <div class="car-cat-item">
                                <a href="{{ url('search-by-category') }}/{{ $item->id }}">
                                    <img src="{{ url('storage') }}/{{ $item->image }}" alt="">
                                    <h4>{{ $item->category }}</h4>
                                </a>
                            </div>
                        </div>
                    @endforeach


                </div>
            </div>
        </section>
        <!-- car-category-area-end -->






        <!-- features-area -->
        {{-- @if(isset($feature))
        <section class="features-area gray-lite-bg pt-120 pb-90">
            <div class="container">
                <div class="row justify-content-center">
                    @foreach ($feature as $item)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-8">
                            <div class="features-item mb-30">
                                <div class="features-icon mb-25">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="">
                                </div>
                                <div class="features-content">
                                    <h5>{{ $item->title }}</h5>
                                    <p>{{ $item->description }}/p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif --}}
        <!-- features-area-end -->



        {{-- Popular Selling Brand --}}

        <section class="popular-selling-brand gray-bg pt-50 pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="popular-selling-wrap">
                            <div class="popular-selling-top">
                                <div class="popular-selling-title">
                                    <h4>popular selling Brands</h4>
                                </div>
                                <div class="see-all-brand">
                                    <a href="#">See all Makes</a>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                @foreach ($brands as $item)
                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <div class="popular-selling-items">
                                            <a href="#"><img src="{{ asset('storage/' . $item->image) }}"
                                                    alt="brand Image" class="w-100"></a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="popular-selling-ad-banner">
                            <a href="#"><img
                                    src="{{ asset('web-asset/web-img/images/popular_selling_banner.jpg') }}"
                                    alt=""></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ENd popular Selling Brandd --}}

        <!-- latest-cars-area -->
        <section class="latest-cars-area latest-cars-three pt-120 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="section-title text-center mb-35">
                            <h2 class="overlay-title">Recommended Sellers</h2>
                            <span class="sub-title">our Featured Brand Tires</span>
                            <h2 class="title">latest Released Tires</h2>
                        </div>
                        <div class="latest-car-menu-wrap">
                            <div class="latest-car-menu-active">
                                <input type="hidden" id="base_url" value="{{ route('get-all-tire') }}">
                                <button class="active all-tire" id="all-tire" data="2" name="all-tire">GOODYEAR</button>
                                <button class="" id="all-tire" data="10">FORCEUM</button>   
                                <button class="" id="all-tire" data="6">FULLWAY</button>
                                <button class="" id="all-tire" data="7">NEXEN</button>
                                <button class="" id="all-tire" data="31">SAILUN</button>
                                <button class="" id="all-tire" data="20">KUMHO</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="latest-cars-wrapper">
                    <div class="row " id="content-show">

                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="latest-car-btn text-center mt-10">
                                <a href="/products" class="btn">SHOW ALL CARS</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- latest-cars-area-end -->

        <!-- about-area -->
        <section class="about-area about-bg pt-120 pb-120"
            data-background="{{ asset('web-asset/web-img/bg/about_bg.jpg') }}">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-img-wrap">
                            <div class="row align-items-end">
                                <div class="col-sm-6">
                                    <div class="about-exp">
                                        <h2>49<span>+</span></h2>
                                    </div>
                                    <div class="about-img">
                                        <img src="{{ asset('web-asset/web-img/images/about_img01.jpg') }}"
                                            alt="">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="about-img">
                                        <img src="{{ asset('web-asset/web-img/images/about_img02.jpg') }}"
                                            alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content-wrap">
                            <div class="section-title white-title mb-40">
                                <span class="sub-title">About Our Company</span>
                                <h2 class="title">More for trade-in could increase car here<span>.</span></h2>
                            </div>
                            <div class="content">
                                <div class="icon">
                                    <img src="{{ url('web-img/images/m.png') }}" alt="">
                                </div>
                                <p>Lorem ipsum, or lipsum as it is sometimes known dummy text used in laying out print,
                                    graphic or web designs. The passage
                                    is attributed to an unknown.</p>
                            </div>
                            <div class="about-list mb-40">
                                <ul>
                                    <li>
                                        <div class="icon"><i class="fas fa-check"></i></div>
                                        Sometimes known dummy
                                    </li>
                                    <li>
                                        <div class="icon"><i class="fas fa-check"></i></div>
                                        Best solution for developing your business
                                    </li>
                                    <li>
                                        <div class="icon"><i class="fas fa-check"></i></div>
                                        Deserunt ad ipsum sint excepteur
                                    </li>
                                    <li>
                                        <div class="icon"><i class="fas fa-check"></i></div>
                                        Lorem sit occaecat ea proident excepteur
                                    </li>
                                </ul>
                            </div>
                            <a href="#" class="btn">LEARN MORE</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-area-end -->

        <!-- exclusive-featured-area -->
        <section class="exclusive-featured-area pt-120 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-7">
                        <div class="section-title text-center mb-70">
                            {{-- <h2 class="overlay-title">Our Services</h2> --}}
                            {{-- <span class="sub-title">our service Tires</span> --}}
                            <h2 class="title">WHY CHOOSE US</h2>
                            <p class="mt-3">
                                Several reasons assure you that we are the right choice for your next tire purchase. From easy financing options available to fast and free shipping policy, Gottires makes the best choice when you need to buy tires online. Furthermore, we offer tire installation services with the best price at the time of your purchase.
                            </p>
                            <div class="line"><img src="{{ asset('web-asset/web-img/images/title_line.png') }}"
                                    alt=""></div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center align-items-xl-start">
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fas fa-shipping-fast" aria-hidden="true"></i>
                            </div>
                            <div class="content">
                                <h5>Fast & Free Shipping</h5>
                                <p>We understand that our customers live busy lives and can’t wait for packages that take weeks to arrive. </p>
                            </div>
                        </div>
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fas fa-shipping-fast" aria-hidden="true"></i>
                            </div>
                            <div class="content">
                                <h5>Risk Free </h5>
                                <p>Ordered the wrong size? The incorrect model? You no longer have use for them? </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4 d-none d-lg-block">
                        <div class="exc-featured-img">
                            <img src="{{ asset('web-asset/web-img/images/exc_featured_img.png') }}" alt="">
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fa fa-money" aria-hidden="true"></i>
                            </div>
                            <div class="content">
                                <h5>Money Guarantee</h5>
                                <p>We at Priority Tire stand behind our products. We are confident in the quality of our tires.</p>
                            </div>
                        </div>
                        <div class="exc-featured-item">
                            <div class="icon">
                                <i class="fas fa-shipping-fast" aria-hidden="true"></i>
                            </div>
                            <div class="content">
                                <h5>Lowest Price</h5>
                                <p>Our company offers a wide range of tires at the best prices available. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- exclusive-featured-area-end -->

        <!-- fact-area -->
        <section class="fact-area fact-bg pt-135 pb-70 jarallax parallax-img"
            data-background="{{ url('admin-img/bg/fact_bg.jpg') }}">
            <div class="fact-area-title">Find your Perfect Car <span class="left"></span><span class="right"></span>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="fact-item mb-50">
                            <div class="fact-icon">
                                <i class="flaticon-car-3"></i>
                            </div>
                            <div class="fact-content">
                                <h3><span class="odometer" data-count="2900"></span>+</h3>
                                <p>NEW CARS IN STOCK</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="fact-item mb-50">
                            <div class="fact-icon">
                                <i class="flaticon-service-1"></i>
                            </div>
                            <div class="fact-content">
                                <h3><span class="odometer" data-count="3400"></span>+</h3>
                                <p>USED CARS IN STOCK</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="fact-item mb-50">
                            <div class="fact-icon">
                                <i class="flaticon-gears"></i>
                            </div>
                            <div class="fact-content">
                                <h3><span class="odometer" data-count="1200"></span>+</h3>
                                <p>SERVICE CENTERS</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="fact-item mb-50">
                            <div class="fact-icon">
                                <i class="flaticon-rocket"></i>
                            </div>
                            <div class="fact-content">
                                <h3><span class="odometer" data-count="34"></span>K</h3>
                                <p>HAPPY CLIENTS</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- fact-area-end -->

        <!-- blog-area -->
        <section class="blog-area pt-120 pb-70">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-7">
                        <div class="section-title text-center mb-70">
                            <h2 class="overlay-title">Latest Blog</h2>
                            <span class="sub-title">Latest News & Blog</span>
                            <h2 class="title">Update News & Articles</h2>
                            <div class="line"><img src="{{ asset('web-asset/web-img/images/title_line.png') }}" alt=""></div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    

                    @foreach ($blogs as $item)
                   
                        <div class="col-lg-4 col-md-6 col-sm-9">
                            <div class="blog-post-item mb-50">
                                <div class="blog-post-thumb mb-20">
                                    <a href="{{ url('blog') }}/{{ $item->slug }}">
                                        <img src="{{ url('storage') }}/{{ $item->thumbnail }}" alt="">
                                        {{-- <img src="{{ asset('web-asset/web-img/blog/blog_post_thumb01.jpg') }}" alt=""></a> --}}
                                </div>
                                <div class="blog-post-content">
                                    <div class="tag"><a href="{{ url('blog') }}/{{ $item->slug }}">{{ $item->category->category_name }}</a></div>
                                    <h3><a href="{{ url('blog') }}/{{ $item->slug }}">{{ $item->title }}</a></h3>
                                    <div class="blog-post-meta">
                                        <ul>
                                            {{-- <li><i class="far fa-user"></i><a href="#">Jon Deo</a></li>
                                            <li><i class="far fa-calendar-alt"></i> Mar 10, 2020</li> --}}
                                            <li class="read-more"><a href="{{ url('') }}/{{ $item->slug }}"><i class="fas fa-angle-double-right"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                   
                </div>
            </div>
        </section>
        <!-- blog-area-end -->
    @endsection

    @section('script')
       @include('web.home.js.index')
    @endsection
