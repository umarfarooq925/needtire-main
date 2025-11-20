<!-- footer-brand-area -->
<div class="footer-brand-area">
    <div class="container">
        <div class="row align-items-center">
        {{--
            <div class="col-lg-4 col-md-6 order-2 order-md-0">
                <div class="footer-logo">
                    @if(isset(NT::getData()['footerlogo']))

                    <a href="#"><img src="{{ asset('storage/'.NT::getData()['footerlogo']->logo_img ) }}" alt=""></a>
                    @endif
                </div>
            </div>
            <div class="col-lg-8 col-md-6">
                <div class="row footer-brand-active">
                    @foreach (NT::getData()['brandImgs'] as $item)
                    <div class="col">
                        <div class="footer-brand-item">
                            <img src="{{ asset('storage/'.NT::getData()['brandImgs']->logo_img ) }}" alt="">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            --}}
        </div>
    </div>
</div>
<!-- footer-brand-area-end -->

</main>
<!-- main-area-end -->





<!-- footer-area -->
<footer class="footer-bg" data-background="img/bg/footer_bg.jpg">
    <div class="footer-top-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-widget black-bg mb-50">
                        <div class="fw-title mb-30">
                            <h4 class="title">Contact Us</h4>
                        </div>
                        <div class="footer-text mb-45">
                            <p>There are many variations of passaes of orem ipsum available, but the majority have in some form, by ipsum
                                injected</p>
                        </div>
                        <div class="footer-contact">
                            <ul>
                                <li>
                                    <div class="icon"><i class="fas fa-phone"></i></div>
                                    <div class="content">
                                        <span>PHONE NUMBER</span>
                                        <p><a href="tel:12345678">+01 (845) 965 785</a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon"><i class="fas fa-envelope"></i></div>
                                    <div class="content">
                                        <span>EMAIL ADDRESs</span>
                                        <p><a href="/cdn-cgi/l/email-protection#b4dddad2dbf4c7c1c4c4dbc6c09ad7dbd9"><span class="__cf_email__" data-cfemail="deb7b0b8b19eadabaeaeb1acaaf0bdb1b3">[email&#160;protected]</span></a></p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div class="content">
                                        <span>address</span>
                                        <p>East 40th Street New York, NY, USA</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="footer-right-wrap">
                        <div class="row justify-content-between">
                            <div class="col-lg-3 col-md-3 col-sm-6">
                                <div class="footer-widget mb-50">
                                    <div class="fw-title mb-30">
                                        <h6 class="title">CUSTOMER SERVICE</h6>
                                    </div>
                                    <div class="fw-link">
                                        <ul>
                                            <li><a href="/dropshipper">Become a Dropshipper</a></li>
                                            <li><a href="#">Track My Order</a></li>
                                            <li><a href="/speed-rating-chart">Speed Rating Chart</a></li>
                                            <li><a href="/cancel-order">Cancelling Order</a></li>
                                            <li><a href="/modify-order">Modifying Order</a></li>
                                            <li><a href="/return-tire">Returning Tire</a></li>
                                            <li><a href="#">Wholesale Membership</a></li>
                                            <li><a href="#">Sitemap</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6">
                                <div class="footer-widget mb-50">
                                    <div class="fw-title mb-30">
                                        <h6 class="title">COMPANY INFORMATION</h6>
                                    </div>
                                    <div class="fw-link">
                                        <ul>
                                            <li><a href="#">FAQs</a></li>
                                            <li><a href="#">Shipping Info</a></li>
                                            @foreach(NT::getPages()->whereNotIn('slug',['about-us']) as $rows)
                                            <li><a href="{{url('/$about_us->slug')}}">{{$rows->title}}</a></li>
                                            @endforeach
                                    
                                            <li><a href="#">Deals</a></li>
                                            <li><a href="#">Partners</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-5 col-lg-6 col-md-6">
                                <div class="footer-widget mb-50">
                                    <div class="fw-title mb-30">
                                        <h4 class="title">Subscribe Us</h4>
                                    </div>
                                    <div class="footer-newsletter">
                                        <form action="{{ url('subscibe-newsletter') }}" method="post">
                                            @csrf
                                            <input type="email" name="email" placeholder="Your Mail...">
                                            <button type="submit"><i class="fas fa-angle-double-right"></i></button>
                                        </form>
                                    </div>
                                    <div class="footer-social">
                                        <ul>
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="footer-payment-method-wrap">
                            <div class="content">
                                <p>We know that honesty and transparency friendly customer service</p>
                            </div>
                            <div class="payment-card">
                                <img src="img/images/payment_card.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="copyright-text">
                        <p>Copyright © 2022. All rights reserved. by Need Tire</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <button class="scroll-top scroll-to-target" data-target="html">
                        <i class="fas fa-angle-up"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer-area-end -->
