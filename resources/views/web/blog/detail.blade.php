@extends('layouts.web_layout')
@section('title', )

@section('content')
    <!-- main-area -->
    <main class="mt-70">

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area breadcrumb-bg" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>{{ $blog->title }}</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ $blog->title }}</li>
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
                    
                    <div class="col-lg-8">
                        <div class="blog--post">
                            <div class="blog--post--thumb">
                                <img src="{{ url('storage') }}/{{ $blog->thumbnail }}" alt="" class="img-fluid">
                            </div>
                            <div class="blog--post--content blog-details-content">
                                <div class="blog--post--tag">
                                    <span class="date"><i class="far fa-calendar-alt"></i>November 14, 2021</span>
                                </div>
                                <h2>{{ $blog->title }}</h2>

                                <div>
                                    @php
                                        $detailDescription = html_entity_decode($blog->body);
                                        echo $detailDescription;
                                    @endphp
                                </div>
                                
                                <div class="blog-details-bottom">
                                    <div class="related-tag">
                                        <h5><span>+</span> Related Tags :</h5>
                                        <ul>
                                            <li><a href="#">{{ $blog->meta_keywords }}</a></li>
                                        </ul>
                                    </div>
                                    {{-- <div class="social-share">
                                        <h5>Social Share :</h5>
                                        <div class="blog-post-share">
                                            <ul>
                                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                                <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
                                                <li><a href="#"><i class="fab fa-snapchat-ghost"></i></a></li>
                                                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                            </ul>
                                        </div>
                                    </div> --}}
                                </div>
                                {{-- <div class="avatar-post mt-50 mb-80">
                                    <div class="post-avatar-img">
                                        <img src="img/blog/post_avatar_img.jpg" alt="img">
                                    </div>
                                    <div class="post-avatar-content">
                                        <h5>Thomas Alex</h5>
                                        <p>Leopard Leopard &amp; Pythong Print Anorak Jacket In Beige but also the leap into electronic typesetingd the remaining.</p>
                                        <ul>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="blog-comment-wrap mb-80">
                                    <h3 class="widget-title">(03) Comments</h3>
                                    <div class="blog-comment">
                                        <ul>
                                            <li>
                                                <div class="single-comment">
                                                    <div class="comment-avatar-img">
                                                        <img src="img/blog/comment_avatar01.jpg" alt="img">
                                                    </div>
                                                    <div class="comment-text">
                                                        <div class="comment-avatar-info">
                                                            <div class="left">
                                                                <h5>Daisy Waterstone. <span class="comment-date">January 13, 2021</span></h5>
                                                                <div class="rating">
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                </div>
                                                            </div>
                                                            <a href="#" class="comment-reply-link">Reply _</a>
                                                        </div>
                                                        <p>Aliquet cursus quam. Pellentesque pulvin condimentum dictum, sapien auctor tortoris vulput sapien
                                                            tortor velit. Sed nulla congue Curabitr.</p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="single-comment">
                                                    <div class="comment-avatar-img">
                                                        <img src="img/blog/comment_avatar02.jpg" alt="img">
                                                    </div>
                                                    <div class="comment-text">
                                                        <div class="comment-avatar-info">
                                                            <div class="left">
                                                                <h5>Hamil Alexander. <span class="comment-date">January 13, 2021</span></h5>
                                                                <div class="rating">
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                    <i class="fas fa-star"></i>
                                                                </div>
                                                            </div>
                                                            <a href="#" class="comment-reply-link">Reply _</a>
                                                        </div>
                                                        <p>Aliquet cursus quam. Pellentesque pulvin condimentum dictum, sapien auctor tortoris vulput sapien
                                                            tortor velit. Sed nulla congue Curabitr.</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="comment-reply-box">
                                    <h3 class="widget-title">Post a Comment</h3>
                                    <form action="#" class="comment-form">
                                        <textarea name="message" id="comment-message" placeholder="Your Comment"></textarea>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" placeholder="Your Name*">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="email" placeholder="Your Email*">
                                            </div>
                                        </div>
                                        <button class="btn">Submit</button>
                                    </form>
                                </div> --}}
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
