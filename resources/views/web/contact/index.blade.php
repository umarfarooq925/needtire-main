@extends('layouts.web_layout')

@section('content')
    <!-- main-area -->
    <main class="mb-5 pb-5 mt-5">

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area breadcrumb-bg" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>Contact Us</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->

        <!-- contact-area -->
        <section class="contact-area pt-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6">
                        <div class="contact-info-wrap">
                            <div class="section-title text-left mb-25">
                                <span class="sub-title">contact information</span>
                                <h2 class="title">Our Address Support</h2>
                                <div class="line"><img src="img/images/title_line.png" alt=""></div>
                            </div>
                            <p>Contact information is the data you provide that lets recruiters get in touch with you. For
                                all professionals.</p>
                            <ul class="contact-info-list">
                                <li>
                                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div class="content">
                                        <h5>Company Office</h5>
                                        <p>4998 S. Royal Atlanta Dr., Ste F, Tucker, GA 30084</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon"><i class="fas fa-phone-alt"></i></div>
                                    <div class="content">
                                        <h5>Hotline Number</h5>
                                        <p><a href="tel:123456789">+01 (845) 965 785</a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon"><i class="far fa-envelope"></i></div>
                                    <div class="content">
                                        <h5>Ask your question</h5>
                                        <p>info@needtire.com</span></a>
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-6">
                        <div class="contact-form-wrap">
                            <div class="login-wrap">
                                <h3 class="widget-title">Send your <span>request</span></h3>
                                @if ($success = Session::get('success'))
                                    <div class="alert alert-success alert-block">
                                        <button type="button" class="close" data-dismiss="alert">×</button>
                                        <strong>{{ $success }}</strong>
                                    </div>
                                @endif
                                <form action="{{ url('contact-form') }}" method="POST" class="login-form">
                                    @csrf
                                    <div class="form-grp">
                                        <label for="name">Your Name <span>*</span></label>
                                        <input type="text" name="name" id="name" placeholder="Jon Deo">
                                        @error('name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-grp">
                                        <label for="email">Your Email <span>*</span></label>
                                        <input type="email" name="email" id="email" placeholder="info@car.com">
                                        @error('email')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-grp">
                                        <label for="message">Your Massage <span>*</span></label>
                                        <textarea name="message" name="message" id="message" placeholder="Hello..."></textarea>
                                        @error('message')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                                        <div class="col-md-6">
                                            {!! RecaptchaV3::field('contact-form') !!}
                                            @if ($errors->has('g-recaptcha-response'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="submit" class="btn">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-area-end -->


    </main>
    <!-- main-area-end -->
@endsection
