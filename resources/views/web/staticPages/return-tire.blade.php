@extends('layouts.web_layout')

@section('content')

<main class="mt-70">

    <section class="breadcrumb-area breadcrumb-bg" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-content text-center">
                        <h2>Return Your Tire</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Return Your Tire</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="inventory-list-area gray-lite-bg pt-5 pb-5" >
        <div class="container">
           

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <p class="text-gray-200">
                                To initiate a return, you can start by calling Tire America Customer Service at (844) 278-7227. Tire America utilizes FedEx for all returns whether they have been shipped to an Installer or to another address. Once a return is initiated, Customer Service will work with you to schedule FedEx to pick up the tires. Tires must be picked up within 14 days of initiating the return, or a new return must be initiated with Customer Service.
                            </p>
                            <p>
                                On the scheduled pickup date, the tires must be ready and available for pick up. FedEx will complete the return shipping label and scan it into their system when the tires are picked up at the designated location.
                            </p>
                            <p>
                                Once the tires have been picked up and scanned by FedEx, the refund will be issued via the original payment method.
                            </p>
                            <p>
                                Please note that there will be shipping charges for each returned tire. In the event that it is determined a tire is defective or the tire(s) delivered do not match your order, the shipping charges will be waived.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

</main>
@endsection
