@extends('layouts.web_layout')

@section('content')

<main class="mt-70">

    <section class="breadcrumb-area breadcrumb-bg" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-content text-center">
                        <h2>Cancel  Your Order</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Cancel  Your Order</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="inventory-list-area gray-lite-bg pt-5 pb-5">
        <div class="container">
            <div class="row mt-4">
                <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body p-5">
                                <p class="text-gray-200">
                                    You can cancel your order if the product has not shipped from one of our warehouses. This can be done from within your order on www.gottires.com or by calling Customer Service at (844) 278-7227.
                                </p>
                            </div>
                        </div>
                </div>
            </div>

        </div>
    </section>
</main>

@endsection
