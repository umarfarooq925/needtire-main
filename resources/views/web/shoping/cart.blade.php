@extends('layouts.web_layout')

@section('content')

    <section class="pt-5 pb-5" style="margin-top: 135px;">
        <div class="container">
            <div class="row w-100">
                <div class="col-lg-12 col-md-12 col-12">
                    <h3 class="display-5 mb-2 text-center">Shopping Cart</h3>
                    <p class="mb-5 text-center">
                        <i class="text-info font-weight-bold" style="color: #ff5400!important;">{{ $items->count() }}</i> items in your cart</p>
                    <div class="row">
                        <div class="col-md-12">
                            <table id="shoppingCart" class="table table-condensed table-responsive">
                                <thead>
                                <tr>
                                    <th style="width:68%">Product</th>
                                    <th style="width:12%">Price</th>
                                    <th style="width:10%">Quantity</th>
                                    <th style="width:16%">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = 0; 
                                    @endphp
                                @foreach($items as $item)
                                    <tr>
                                        <td data-th="Product">
                                            <div class="row">
                                                <div class="col-md-3 text-left">
                                                 <img src="https://peachtires.tirevault.net/DesktopModules/autobiz_vault/Thumbnail.ashx?IP=/Portals/2/WebSyncImages/{{ $item->products->image->filename  }}">

                                                </div>
                                                <div class="col-md-9 text-left mt-sm-2">
                                                    <h4>{{ $item->products->name }}</h4>
                                                    <p class="font-weight-light">{{ $item->name }}</p>
                                                    <p>{{ $item->products->description }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td data-th="Price">${{ $item->price }} </td>
                                        <td data-th="Quantity">
                                            <h3>
                                                {{ $item->prod_qty }}
                                            </h3>
                                        </td>
                                        <td class="actions" data-th="">
                                            <div class="text-right">
                                                <button class="btn btn-white border-secondary bg-white btn-md mb-2">
                                                    <i class="fas fa-sync"></i>
                                                </button>
                                                <a href="#"  onclick="deleteCart(event,this,'{{ route('deletecart',['id' => $item->id] ) }}')" content="delete cart" class="btn btn-white border-secondary btn-md mb-2">
                                                    <i class="far fa-trash-alt"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                @php
                                    $total +=  $item->price; 
                                @endphp
                                @endforeach

                            </table>
                        </div>
                    </div>
                    <div class="float-right text-right">
                        <h4>Subtotal:</h4>
                        
                        <h1>${{ $total }}</h1>
                    </div>
                </div>
            </div>
            <div class="row mt-4 d-flex align-items-center">
                <div class="col-sm-6 order-md-2 text-right">
                    <a href="/check-out" class="btn btn-primary mb-4 btn-lg pl-5 pr-5">Checkout</a>
                </div>
                <div class="col-sm-6 mb-3 mb-m-1 order-md-1 text-md-left">
                    <a href="/produts">
                        <i class="fas fa-arrow-left mr-2"></i> Continue Shopping</a>
                </div>
            </div>
        </div>
    </section>


@endsection
