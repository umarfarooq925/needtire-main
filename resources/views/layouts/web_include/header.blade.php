<!-- header-area -->
<header class="header-style-three transparent-header">
    <div class="header-top-wrap">
        <div class="container custom-container">
            <div class="row">
                <div class="col-md-6 d-none d-md-block">
                    <div class="header-top-action">
                        <ul>
                            <li><i class="far fa-envelope"></i><a href="#"></a>Info@needtire.com</li>
                            <li><i class="far fa-clock"></i> 10:00 AM To 5:00 PM</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="header-top-right">
                        <ul>
                            <li class="header-top-login">
                                @if (Auth::check())
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" type="button" id="dropdownMenuButton"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="far fa-user-circle"></i> {{ Auth::user()->first_name }}
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"
                                            style="left: -60px!important">
                                            <a class="dropdown-item" href="{{ url('my-orders') }}">My Orders</a>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" style="background: none;
                                                            color: inherit;
                                                            border: none;
                                                            cursor: pointer;
                                                            outline: inherit;
                                                               padding-left: 23px;
                                                            font-size: 13px;
                                                                             ">Logout</button>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ url('login') }}"><i class="far fa-user-circle"></i> LOGIN</a>
                                    <a href="{{ url('register') }}">REGISTER</a>
                                @endif

                            </li>
                            <li class="header-top-social">
                                <a href="#"><i class="fab fa-facebook-square"></i></a>
                                <a href="#"><i class="fab fa-twitter-square"></i></a>
                                <a href="#"><i class="fab fa-vimeo-square"></i></a>
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="sticky-header" class="main-header menu-area">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="mobile-nav-toggler"><i class="fas fa-bars"></i></div>
                    <div class="menu-wrap">
                        <nav class="menu-nav show">
                            <div class="logo">
                            {{--
                                @if (isset(NT::getData()['headerlogo']))
                                <a href="/" class="sticky-logo-none"><img src="{{ asset('storage/'.NT::getData()['headerlogo']->logo_img ) }}"
                                    alt="Logo"></a>
                            <a href="/" class="sticky-logo-active"><img src="{{ asset('storage/'.NT::getData()['headerlogo']->logo_img ) }}"
                                    alt="Logo"></a>
                                @endif
                                --}}
                            </div>
                            <div class="navbar-wrap main-menu d-none d-lg-flex">
                                <ul class="navigation">
                                    <li class="active"><a href="/">Home</a>
                                    </li>

                                    <li><a href="{{ url('/products') }}">Products</a></li>

                                    {{-- @php($pages = NT::getPages())
                                    @php($about_us = $pages->where('slug','about-us')->first())

                                        <li><a href="{{url('/$about_us->slug')}}">{{$about_us->title}}</a></li> --}}


                                    <li><a href="{{ url('/blogs') }}">Blogs</a></li>
                                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                                </ul>
                            </div>
                            <div class="header-action d-none d-md-block">
                                <ul>
                                    <li class="header-shop-cart"><a href="#"><i class="fas fa-shopping-basket"></i><span>
                                        {{-- {{ NT::getData()->count() }} --}}
                                    </span></a>
                                    <ul class="minicart">
                                        @foreach (NT::getData()['cartItems'] as $item)

                                            <li class="d-flex align-items-start">
                                                <div class="cart-img" style="height: 10% !important;">

                                                    <a href="#">
                                                    <img src="http://peachtires.tirevault.net/DesktopModules/autobiz_vault/Thumbnail.ashx?IP=/Portals/2/WebSyncImages/{{$item->products->image->filename}}" alt="">
                                                    </a>
                                                </div>
                                                <div class="cart-content">
                                                    <h4>
                                                        <a href="#"><b>Product: </b>{{ $item->products->name }}</a>
                                                    </h4>
                                                    <div class="cart-price">
                                                        <span class="new"><b>Price: </b> {{ $item->price }}</span>

                                                    </div>
                                                </div>
                                                <div class="del-icon">
                                                    <a class="btn btn-sm bg-info" href="#" onclick="deleteCart(event,this,'{{ route('deletecart',['id' => $item->id] ) }}')" content="delete cart">
                                                        <i class="far fa-trash-alt text-light"></i>
                                                    </a>
                                                </div>
                                            </li>
                                        @endforeach

                                        {{-- <li>
                                            <div class="total-price">
                                                <span class="f-left">Total:</span>
                                                <span class="f-right">$239.9</span>
                                            </div>
                                        </li> --}}
                                        <li>
                                            <div class="checkout-link">
                                                @if (Auth::check())
                                                    <a href="/cart">Shopping Cart</a>
                                                @endif
                                                <a class="red-color" href="/check-out">Checkout</a>
                                            </div>
                                        </li>
                                    </ul>
                                    </li>
                                    <li class="header-btn"><a href="{{ url('contact') }}" class="btn">get a
                                            quote</a></li>
                                    <li class="header-search">
                                        <a href="#" data-toggle="collapse" data-target="#collapse-search-body"
                                            aria-expanded="false" aria-controls="collapse-search-body">
                                            <i class="fas fa-search"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                    <!-- Mobile Menu  -->
                    <div class="mobile-menu">
                        <div class="menu-backdrop"></div>
                        <div class="close-btn"><i class="fas fa-times"></i></div>

                        <nav class="menu-box">
                            <div class="nav-logo"><a href="index.html"><img src="img/logo/logo.png" alt=""
                                        title=""></a>
                            </div>
                            <div class="menu-outer">
                                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                            </div>
                            <div class="social-links">
                                <ul class="clearfix">
                                    <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                                    <li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
                                    <li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
                                    <li><a href="#"><span class="fab fa-instagram"></span></a></li>
                                    <li><a href="#"><span class="fab fa-youtube"></span></a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                    <!-- End Mobile Menu -->
                </div>
            </div>
        </div>
        <div id="collapse-search-body" class="collapse-search-body collapse">
            <div class="search-body">
                <div class="container custom-container">
                    <form action="{{ url('/search') }}">
                        <div class="form-item">
                            <input name="query" placeholder="Search Brand Here...">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header-area-end -->

<script>

function deleteCart(event, obj, route) {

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
            $.get(route,function(response)
            {

                if (response.status){

                    messageToaster('success', response.message, 'Success');

                        location.reload(true);

                    } else {

                    messageToaster('error', response.message, 'Failed');

                }
            });

        } else {
            messageToaster('error', response.message, 'Failed');

        }
    });

}

</script>
