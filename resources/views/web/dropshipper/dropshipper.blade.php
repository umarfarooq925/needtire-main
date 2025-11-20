@extends('layouts.web_layout')


@section('content')




    <!-- main-area -->
    <main class="" style="margin-top: 180px">

        <!-- breadcrumb-area -->
        <section class="breadcrumb-area pb-5" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>Become Dropshipper</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Become Dropshipper</li>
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
        <section class="login-register-area gray-lite">
            <div class="container">
                <div class="">
                    <div class="row no-gutters justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow p-5">
                                <form method="POST" action="{{ route('dropshipper-form') }}" class="login-form">
                                    @csrf
                                    <div class="row" style="border-bottom: 1px solid #f7f7f7">
                                        <div class="col-md-12 text-center mb-4">
                                            <h3 class="" style="font-size: 20px; font-weight: 600;">Fill
                                                This Form to Become our Dropshipper</h3>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="userName">First Name <span>*</span></label>
                                                <input type="text" id="first_name" value="{{ old('first_name') }}"
                                                    name="first_name" >
                                                @if ($errors->has('first_name'))
                                                    <div class="error text-danger">{{ $errors->first('first_name') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="password2">Last Name <span>*</span></label>
                                                <input type="text" id="last_name" value="{{ old('') }}"
                                                    name="last_name" >
                                                @if ($errors->has('last_name'))
                                                    <div class="error text-danger">{{ $errors->first('last_name') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="email">Date of Birth (Optional)</label>
                                                <input type="date" id="email" name="dob" value="{{ old('dob') }}"
                                                    placeholder="eg:5/7/1970">

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="phone">E-Mail Address</label>
                                                <input type="text" id="email" name="email" value="{{ old('email') }}"
                                                    >
                                                @if ($errors->has('email'))
                                                    <div class="error text-danger">{{ $errors->first('email') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3" style="border-bottom: 1px solid #f7f7f7">
                                        <div class="col-md-12 text-center">
                                            <h3 class="" style="font-size: 20px; font-weight: 600;">
                                                Company Details
                                            </h3>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-grp">
                                                <label for="userName">Company Name (Optional)</label>
                                                <input type="text" id="comp_name" name="comp_name"
                                                    value="{{ old('comp_name') }}" >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3" style="border-bottom: 1px solid #f7f7f7">
                                        <div class="col-md-12 text-center">
                                            <h3 class="" style="font-size: 20px; font-weight: 600;">
                                                Your Address
                                            </h3>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-grp">
                                                <label for="userName">Street Address<span>*</span></label>
                                                <input type="text" id="st_address" name="st_address"
                                                    value="{{ old('st_address') }}"
                                                    >
                                                @if ($errors->has('st_address'))
                                                    <div class="error text-danger">{{ $errors->first('st_address') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="userName">City<span>*</span></label>
                                                <input type="text" id="city" name="city" 
                                                    value="{{ old('city') }}">
                                                @if ($errors->has('city'))
                                                    <div class="error text-danger">{{ $errors->first('city') }}</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="userName">Post Code<span>*</span></label>
                                                <input type="text" id="post_code" name="post_code" 
                                                    value="{{ old('post_code') }}">
                                                @if ($errors->has('post_code'))
                                                    <div class="error text-danger">{{ $errors->first('post_code') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="userName">State/Province<span>*</span></label>
                                                <input type="text" id="state_province" name="state_province"
                                                     value="{{ old('state_province') }}">
                                                @if ($errors->has('state_province'))
                                                    <div class="error text-danger">
                                                        {{ $errors->first('state_province') }}</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="userName">Country<span>*</span></label>
                                                <input type="text" id="country" name="country"
                                                    value="USA" readonly>
                                                @if ($errors->has('country'))
                                                    <div class="error text-danger">{{ $errors->first('country') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3" style="border-bottom: 1px solid #f7f7f7">
                                        <div class="col-md-12 text-center">
                                            <h3 class="" style="font-size: 20px; font-weight: 600;">
                                                Your Contact Information
                                            </h3>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="userName">Telephone Number<span>*</span></label>
                                                <input type="text" id="number" name="number"
                                                    value="{{ old('number') }}">
                                                @if ($errors->has('number'))
                                                    <div class="error text-danger">{{ $errors->first('number') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-grp">
                                                <label for="userName">Fax Number (Optional)</label>
                                                <input type="text" id="fax_number" value="{{ old('fax_number') }}"
                                                    name="fax_number" >
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-grp">
                                                <label for="userName">How did you find us?<span>*</span></label>
                                                <select class="form-select" value="{{ old('find_us') }}"
                                                    name="find_us" aria-label="Default select example"
                                                    style="width: 100%;
                                                    display: block;border: 1px solid #ebebeb;background: #f7f7f7;border-radius: 3px;padding: 13px 20px;">
                                                    <option selected>Select One</option>
                                                    <option value="google_adds">Google Advertisement</option>
                                                    <option value="google_search">Google Search</option>
                                                    <option value="yahoo_search">Yahoo Search</option>
                                                    <option value="bing_search">Bing search</option>
                                                    <option value="facebook">Facebook</option>
                                                    <option value="twitter">Twitter</option>
                                                    <option value="other">Other</option>
                                                </select>
                                                @if ($errors->has('find_us'))
                                                    <div class="error text-danger">{{ $errors->first('find_us') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3" style="border-bottom: 1px solid #f7f7f7">
                                        <div class="col-md-12 text-center">
                                            <h3 class="" style="font-size: 20px; font-weight: 600;">
                                                About Your Self
                                            </h3>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-grp">
                                                <label for="userName">About Your Self <span>*</span></label>
                                                {{-- <input type="password" id="password"  name="password"> --}}
                                                <textarea name="info" id="" class="form-control" cols="30" rows="5"></textarea>
                                                @if ($errors->has('info'))
                                                    <div class="error text-danger">{{ $errors->first('info') }}</div>
                                                @endif
                                            </div>
                                        </div>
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
                                    {{-- <span class="or">Or</span> --}}
                                    {{-- <ul class="action"> --}}
                                    {{-- <li>Continue with :</li> --}}
                                    {{-- <li><a href="#"><img src="{{ url('web-img/icon/google.png') }}" alt=""></a></li> --}}
                                    {{-- <li><a href="#"><img src="{{ url('web-img/icon/twitter.png') }}" alt=""></a></li> --}}
                                    {{-- </ul> --}}
                                    <div class="text-center">
                                        <button type="submit" class="btn">Submit</button>
                                    </div>
                                </form>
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
   






