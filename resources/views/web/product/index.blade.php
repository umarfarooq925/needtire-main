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
                                    <li class="find">Total Tires Find : <span>
                                            {{-- {{$count1}} --}}
                                        </span></li>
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
                        @foreach ($items as $item)
                
                            <div class="inventory-list-item">
                                <div class="inventory-list-thumb text-center">
                                    <img src="https://peachtires.tirevault.net/DesktopModules/autobiz_vault/Thumbnail.ashx?IP=/Portals/2/WebSyncImages/{{ $item->image->filename  }}"
                                        alt="">
                                    <ul class="inv-thumb-meta">
                                        <li><a href="https://peachtires.tirevault.net/DesktopModules/autobiz_vault/Thumbnail.ashx?IP=/Portals/2/WebSyncImages/{{ $item->image->filename}}"
                                                class="popup-image" data-toggle="tooltip" data-placement="top"
                                                data-original-title="View Image"><i class="fas fa-camera"></i></a></li>
                                        <li><a href="#" data-toggle="tooltip" data-placement="top"
                                                data-original-title="Add to Favorite"><i class="fas fa-star"></i></a>
                                        </li>
                                        <li><a href="{{ url('/product-detail') }}/{{ $item->id }}"
                                                data-toggle="tooltip" data-placement="top" data-original-title="Details"><i
                                                    class="fas fa-plus"></i></a></li>
                                    </ul>
                                </div>
                                <div class="inventory-list-content">
                                    <div class="inv-content-top">
                                        <ul>
                                            <li class="option">
                                             
                                             
                                                    <a href="#">InStock {{ $item->qty }}</a>
                                                
                                            </li>
                                            {{-- <li class="price">$13,000<span>/mo</span></li> --}}
                                        </ul>
                                    </div>
                                    <h6><a href="#">{{ $item->brand->name }}</a></h6>
                                    <h4><a href="{{ url('/product-detail') }}/{{ $item->id }}/{{ $item->name }}">{{ $item->name }}</a>
                                    </h4>
                                    <p class="location"><i
                                            class="fa-solid fa-circle-info"></i>{{ $item->description }}</p>
                                    <div class="inv-item-meta">
                                        <ul>
                                            <li class="call"><a href="#"><i class="fas fa-shipping-fast"></i>Free
                                                    Shipping</a></li>
                                            <li><i class="fas fa-handshake"></i> Risk-Free Guarantee</li>
                                            @php($specs = $item->getSpecificationByProductId($item->name))
                                            @if(isset($specs->id))

                                            @php($shipping_prices = $shipping_details->where('width' , $specs->width)->where('ratio',$specs->ratio)->where('rim',$specs->rim)->first() )

                                            @if(isset($shipping_prices->id))

                                            <li>Price : ${{ NT::calculateTotalPrice($item->price,$shipping_prices->price) }}</li>
                                            @else

                                            <li>Price : ${{ NT::calculateTotalPrice($item->price, 0) }}</li>
                                            @endif
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                            <div class="text-end">
                                {{ $items->links() }}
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
