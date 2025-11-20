@extends('layouts.web_layout')
@php($content = $item->description)

@section('content')
    <!-- main-area -->
    <main class="mt-70">

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area breadcrumb-bg inventory-details-breadcrumb"
        data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>{{ $item->description }}</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{ url('/products') }}">All Products</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ $item->name }}</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->


        <!-- inventory-list-area -->
        <section class="inventory-details-area gray-lite-bg pt-70 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="inventory-details-description mb-30">
                            <div class="inv-details-title">
                                <h5>{{ $item->description }}</h5>
                            </div>
                            <div class="inv-details-img">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <img src="http://peachtires.tirevault.net/DesktopModules/autobiz_vault/Thumbnail.ashx?IP=/Portals/2/WebSyncImages/{{ $item->image->filename }}"
                                        alt="">
                                    </div>
                                    <div class="col-sm-8">
                                        <div class="inventory-list-content prod_data">
                                            <h1><a href="#">{{ $item->brand->name }}</a></h1>
                                            <h4><a
                                                    href="{{ url('/detail-products') }}/{{ $item->id }}">{{ $item->name }}</a>
                                            </h4>
                                            <p class="location"><i
                                                    class="fa-solid fa-circle-info"></i>{{ $item->long_description }}</p>
                                            <div class="inv-item-meta">

                                                <form action="{{ url('/add-to-cart') }}" id="form-add-to-cart" method="POST">
                                                    @csrf
                                                    <div class="d-flex justify-content-between border-top">
                                                    @if(isset($shipping_prices->id))
                                                  
                                                        <h3>

                                                            Price :
                                                            <span>${{ NT::calculateTotalPrice($item->price,$shipping_prices->price) }}</span>
                                                            <input type="hidden" name="price" value="{{ NT::calculateTotalPrice($item->price,$shipping_prices->price) }}">
                                                        </h3>
                                                        @else
                                                        <h3>
                                                            Price :
                                                            <span>${{ NT::calculateTotalPrice($item->price, 0) }}</span>
                                                            <input type="hidden" name="price" value="{{ NT::calculateTotalPrice($item->price, 0) }}">
                                                        </h3>

                                                        @endif

                                                        <div class="d-flex">
                                                            <div class="quantity">

                                                                <a href="#" class="quantity__minus"><span>-</span></a>
                                                                <input name="prod_qty" type="text" class="quantity__input"
                                                                    value="0">
                                                                <a href="#" class="quantity__plus" ><span>+</span></a>
                                                            </div>
                                                            <input type="hidden" value="{{ $item['id'] }}"
                                                                name="product_id" class="product_id">
                                                            <li class="call pl-5">
                                                                {{-- <a href="{{ url('/cart-process') }}" class="addToCartBtn"><i class="fas fa-shopping-cart"></i> --}}
                                                                {{-- Add To Cart</a> --}}
                                                                <button id="submit-cart" class="addToCartBtn btn btn-primary" type="submit" content="add product to cart" onclick="addToCart(event,this,'#form-add-to-cart')">
                                                                    <i class="fas fa-shopping-cart" ></i> Add
                                                                    cart</button>
                                                            </li>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @include('web.product.model')
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="inventory-list-content">
                                                <div class="inv-content-top">
                                                    <ul class="ul">
                                                        <li class="option1 option mb-3">
                                                            <a href="#">InStock {{ $item->total_qty }}</a>
                                                        </li>
                                                        <li><i class="fas fa-star text-orange"></i> Rim NOT INCLUDED</li>
                                                        <li><i class="fas fa-star text-orange"></i> Tread pattern & sidewall design may vary from pictures</li>
                                                        {{-- <li class="price">$13,000<span>/mo</span></li> --}}
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 bg-grey mt-3 p-3">
                                        
                                        <div class="row">
                                            <div class="col-6">
                                                <p type="button" data-toggle="modal" data-target="#exampleModalShipping"
                                                    class="">
                                                    <i class="fas fa-shipping-fast"></i> Fast & Free Shipping
                                                </p>
                                            </div>

                                            <div class="col-6">
                                                <p type="button" data-toggle="modal" data-target="#exampleModalMoneyBack"
                                                    class="">
                                                    <i class="fa fa-money" aria-hidden="true"></i> 90 Days Money Back
                                                    Guarantee
                                                </p>
                                            </div>
                                            <div class="col-6">
                                                <p type="button" data-toggle="modal" data-target="#exampleModalFreeBuy" class="mb-0">
                                                  <i class="fas fa-shipping-fast"></i>  Risk Free Buying No Hassle Returns</p>
                                          </div>
                                          <div class="col-6">
                                            <p type="button" data-toggle="modal" data-target="#exampleModalLowest" class="mb-0">
                                              <i class="fas fa-shipping-fast"></i>  Lowest Price & Large Selection</p>
                                      </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Tire Over View --}}
                        <div class="inventory-features mb-30">
                            <div class="inv-details-title">
                                <h5 class="text-center">Overview</h5>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="inventory-features-item">
                                        <h6>Tire Overview</h6>
                                        <span>{{ $item->long_description }}</span>
                                    </div>
                                    <div class="inventory-features-item">
                                        <h6>Manufacturer Part Number:</h6>
                                        <span>{{ $item->name }}</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- TIRE SPECIFICATION --}}
                        <div class="inventory-features mb-30">
                            <div class="inv-details-title">
                                <h5 class="text-center">TIRE SPECIFICATION</h5>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Section WidthIn :</h6>
                                        <span>{{ $data->width }}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Aspect Ratio :</h6>
                                        <span>{{ $data->ratio }}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Rim Diameter :</h6>
                                        <span>{{ $data->rim }}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>MPN :</h6>
                                        <span>{{ $item->name }}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Size :</h6>
                                        <span>{{$shipping_prices->product_description}}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Tire Length :</h6>
                                        <span>{{$shipping_prices->length}}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Tire Width :</h6>
                                        <span>{{$shipping_prices->tire_width}}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Tire Height :</h6>
                                        <span>{{$shipping_prices->height}}</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="inventory-features-item">
                                        <h6>Weight LBS :</h6>
                                        <span>{{$shipping_prices->weight_LBS}}</span>
                                    </div>
                                </div>  

                            </div>
                        </div>
                        {{-- TREAD LIFE WARRANTY --}}
                        <div class="inventory-features mb-30">
                            <div class="inv-details-title">
                                <h5 class="text-center">TREAD LIFE WARRANTY</h5>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <div class="inventory-features-item">
                                        <h6>Tire Overview</h6>
                                        <span>{{ $item->long_description }}</span>
                                    </div>
                                    <div class="inventory-features-item">
                                        {{-- <h6>Manufacturer Part Number:</h6> --}}
                                        <span>This product is not covered by a manufacturer’s treadlife warranty.</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="inventory-review-wrap mb-30">
                            <div class="inv-details-title">
                                <div class="review-top-left">
                                    <h5>Total Reviews {{ $comments->count() }}</h5>
                                    <div class="review">
                                        {{-- <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span>( 4.5 out of 5 )</span> --}}
                                    </div>
                                </div>
                                {{-- <p class="write-review"><a href="#">Write a Review</a></p> --}}
                            </div>

                            <div class="blog-comment">
                                <ul>

                                    @foreach ($comments as $comment)
                                        <li>
                                            <div class="single-comment">
                                                <div class="comment-avatar-img">
                                                    <img src="{{ asset('web-asset/web-img/avatar.jpg') }}"
                                                        class="w-100" alt="img">
                                                </div>
                                                <div class="comment-text">
                                                    <div class="comment-avatar-info">
                                                        <div class="left">
                                                            <h5>{{ $comment->user->first_name }}. <span
                                                                    class="comment-date">{{ $comment->created_at->format('Y-m-d') }}</span>
                                                            </h5>

                                                        </div>
                                                    </div>
                                                    <p>{{ $comment->review }}.</p>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                        @if (Auth::check())
                            <div class="inventory-review-form">
                                <div class="inv-details-title">
                                    <h5>Write a Review</h5>
                                    @if (Session::has('message'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ Session::get('message') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="review-form-wrap">
                                    {{-- <span>Your Rating &amp; Review</span>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div> --}}
                                    <form action="{{ url('submit-review') }}" method="POST">

                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->id }}">
                                        {{-- <input type="text" name="name" placeholder=""> --}}
                                        <textarea name="review" id="message" placeholder="Your Review"></textarea>
                                        <button type="submit" class="btn">Send Review</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-4">
                        @include('layouts.web_include.sidebar')
                    </div>
                </div>
            </div>
        </section>
        <!-- inventory-list-area-end -->
    @endsection

@section('script')

<script>


function addToCart(event, obj, form_id) {
    
event.preventDefault();

swal({
        title: "Are you sure ?",

        showCancelButton: true,

        text: 'You want to ' + $(obj).attr("content"),

        icon: "warning",

        dangerMode: true,

        buttons: true,

    })
    .then((willDelete) => {

        if (willDelete) {
            var obj = $(form_id);

            var form = document.querySelector(form_id) // Find the <form> element

            var formData = new FormData(form); // Wrap form contents

            var route = obj.attr('action');
            $.ajax({

                url: route,

                type: obj.attr('method'),

                data: formData,

                dataType: "json",

                contentType: false,

                cache: false,

                processData: false,

                success: function(result) {

                    if (result.status) {


                        location.reload(true);

                        $(form_id)[0].reset();
                        // alert("sfwer");
                        // alert($('#pills-home-section-' + result.data.sub_section_id));
                        messageToaster('success', result.message, 'Success');


                    } else {

                        messageToaster('error', result.message, 'Failed');

                    }

                },
                error: function(result) { 

                   window.location.href = "{{route('login')}}";

                }
            });

        } else {
            messageToaster('error', result.message, 'Failed');

        }
    });

}


</script>

@endsection