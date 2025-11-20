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



    <section class="inventory-list-area gray-lite-bg pt-5 pb-5">
        <div class="container">

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow">
                        <div class="card-body p-5">
                            <div class="text-center">
                                <table class="table">
                                    <tbody>
                                    <tr>
                                        <td>
                                            Return Within
                                        </td>
                                        <td>
                                            30 Days after item is delivered
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Restocking Fee
                                        </td>
                                        <td>
                                            20%
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Return Shipping Fee
                                        </td>
                                        <td>
                                            $25
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="mt-3">
                                If you need to return items purchased from Gottires.com, pls call 844-278-7227. Returns must be made within 30 days. Only unmounted Tires are eligible for return. If a buyer change their mind during or after the Purchase, 20% restocking fees will be charged. We will not provide Shipping Labels.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

@endsection
