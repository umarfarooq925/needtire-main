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
        <section class="inventory-list-area gray-lite-bg pt-30 pb-30">
            <div class="container">
                <div class="inventory-meta-wrap mb-20">
                    <div class="row align-items-center">
                        <div class="col-xl-8 col-lg-7 col-md-6">
                            <div class="inventory-top-meta">
                                <ul>
                                    <li class="find font-weight-bold"> <h3>{{ strtoupper('Search tires by vehicle') }} </h3> <span></span></li>
                                  
                                </ul>
                            </div>
                        </div>
                   
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                  
                    <img src="{{ asset('web-asset/web-img/car-tires-sport.jpg' ) }}"
                        alt="" width="100%" class="">
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <h3>{{ strtoupper('Total Tires found') }}: {{$vehicle_data->count()}}</h3>
                        <div class="table-responsive">
                            <table class="table">
                            @if(isset($vehicle_data))
                                @foreach($vehicle_data as $rows)

                                    <tr>
                                        <td>
                                        <a href="{{ url('/product-detail') }}/{{ $rows->id }}/{{ $rows->name }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">

                                            <div class="flex-column">
                                            <h5 class=""> {{$rows->name}} </h5> 
                                                <p>{{$rows->description}}</p>
                                            </div>
                                        </a>

                                        </td>
                                    </tr>
                                @endforeach
                            @endif

                            </table>
                        </div>
                       

                    </div>
                </div>
            </div>
        </section>
        <!-- inventory-list-area-end -->

@endsection
