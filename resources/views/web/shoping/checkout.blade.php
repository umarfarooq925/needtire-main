@extends('layouts.web_layout')

@section('content')




    <div class="container pt-5">
        <!-- breadcrumb-area -->
        <section class="breadcrumb-area breadcrumb-bg" data-background="{{ url('public/web-asset/web-img/bg/breadcrumb_bg.jpg') }}" style="margin-top:-30px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="breadcrumb-content text-center">
                            <h2>Check Out Process</h2>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Check Out Process</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb-area-end -->
        <div class="row justify-content-center mb-5">     
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header text-white" style="background: #ff5400">
                        Order Details
                    </div>

                        <div class="card-body">

                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>QTY</th>
                                    <th>Price</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = 0; 
                                    @endphp

                                @foreach($items as $item)
                                    <tr>
                                        <td>{{ $item->products->name }}</td>
                                        <td>{{ $item->prod_qty }}</td>
                                        <td class="item_price">${{ $item->price }}</td>
                                    </tr>
                                    @php
                                        $total +=  $item->price * $item->prod_qty; 
                                    @endphp
                                    
                                @endforeach
                                <tr>
                                    <td><h5>
                                        If You Have any Coupan Then Add Your Coupan
                                    </h5> </td>   
                                </tr>
                                <tr>
                                    <td colspan="2"> <input type="text" name="coupon" class="form-control form-control-sm coupon" id=""> </td>
                                    
                                    <td><a href="" class="btn btn-sm btn-info"  style="padding:8px;" onclick="getCouponPercentage(event,this)"> <i class="fa fa-plus"></i> Coupon</a></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Total Price:</td>
                                    <td> <h4 class="total_amount">${{ $total }}</h4></td>
                                </tr>
                                </tbody>

                            </table>
                        </div>
                      {{--
                        <button type="submit" class="btn btn-block" style="background:#ff5400; color: white ">
                            Place Order
                        </button>
                        --}}  
                    
                </div>

                <div class="card shadow mb-2 mt-3">
                    <div class="card-header text-white" style="background: #ff5400">
                       Payment Details
                    </div>
                    <div class="card-body">
                    <small class="form-errors pull-right req" value="*">{{ $errors->first('relation',":message") }}</small>
                       
                       <label class="">
           
                       <input class="identity_prefix_list" type="radio" name="identity_prefix" value="Acima Checkout" onclick="getPaymentSection(event,this)"> Payment with Acima
                       </label>
                       
                       <label class=" ml-3">
           
                       <input class="identity_prefix_list" type="radio" name="identity_prefix" value="Credit Checkout" onclick="getPaymentSection(event,this)"> Payment with Credit / Debit
                       </label>
    
                        <div class="mt-4" id="acima_section" style="display: none;">
    
                            <a href="https://ams.acimacredit.com/discover/new?utm_campaign=merchant&utm_source=web&merchant_guid=merc-4a443dde-fe89-48f8-8755-c1df2109e03f#/select_location" class="bt btn-sm btn-info mb-4">
                            Click here to proceed with Acima
                            </a>
                            
                            <form action="{{ url('storeorderdetails') }}" method="post" id="form-add-order-details">
                                @csrf
                                <div class="card shadow mt-2">
                                    <div class="card-header text-white" style="background: #ff5400">
                                        Address Details for Shipping
                                    </div>
                                    <div class="card-body">
                                    
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >First Name<i style = "color:red;">*</i></label>
                                                    <input type="text"  class="form-control form-control-sm" value="{{ Auth::user()->first_name }}" name="first_name">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Last name<i style = "color:red;"></i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="last_name" value="{{ Auth::user()->last_name }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Company name <i style = "color:red;"></i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="company_name" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Country <i style = "color:red;">*</i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="country" value="{{ Auth::user()->country }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >City <i style = "color:red;">*</i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="city" value="{{ Auth::user()->city }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Postal code <i style = "color:red;"></i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="postal_code" value="">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Email <i style = "color:red;">*</i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="email" value="{{ Auth::user()->email }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Phone <i style = "color:red;">*</i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="number" value="{{ Auth::user()->number }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Lease no <i style = "color:red;">*</i></label>
                                                    <input type="text"  class="form-control form-control-sm" name="lease_no" value="" >
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                <label class="col-form-label font-weight-bold" >Address <i style = "color:red;">*</i></label>
                                                    <textarea name="st_address" id="" cols="30" rows="2"  class="form-control form-control-sm">{{ Auth::user()->st_address }}</textarea>
                                                </div>
                                            </div>
    
                                           
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button id="submit-cart" class="addToCartBtn btn btn-primary btn-sm float-right" type="submit" content="add details" onclick="addProcess(event,this,'#form-add-order-details')">
                                            Place Order</button>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                   
                        <div class="mt-4" id="credit_section" style="display: none;">
                            <a href="{{url('/pay')}}"  class="bt btn-sm btn-info">
                            Click here to proceed with Credit
                            </a>
                        </div>
    
                    </div>
            </div>

        </div>
    </div>

@endsection
@section('script')

<script>

function getPaymentSection(event,obj)
{

    let payment_method = $(obj).val();
    if(payment_method == "Acima Checkout")
    {
        $('#acima_section').show();
        $('#credit_section').hide();
    }
    else 
    {
        $('#acima_section').hide();
        $('#credit_section').show();

    }
}


function addProcess(event, obj, form_id) {
    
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
                var obj = $(form_id);
    
                var form = document.querySelector(form_id) // Find the <form> element
    
                var formData = new FormData(form); // Wrap form contents
    
                var route = obj.attr('action');
                $.ajax({
    
                    url: route,
    
                    type: obj.attr('method'),
    
                    data: formData,
    
                    dataType: "json",
    
                    contentType: false,
    
                    cache: false,
    
                    processData: false,
    
                    success: function(result) {

                        if (result.status) {
    

                            messageToaster('success', result.message, 'Success');
    
    
                        } else {
    
                            messageToaster('error', result.message, 'Failed');
    
                        }
                        location.reload(true);
    
                    },
                    error: function(result) { 
        
                    }
                });
    
            } else {
                messageToaster('error', result.message, 'Failed');
    
            }
        });
    
    }
    
function getCouponPercentage(event,obj)
{
    event.preventDefault();

    let coupon = $('.coupon').val();
    let route = "{{ url('/couponpercentage') }}";

    $.get(route,{coupon:coupon},function(data){

        
            if(data.product_id > 0)
            {
                let price = $('.item_price').html();
               price = price.replace("$","")
                let discount_price = (parseFloat(data.coupan_discount_price) / 100) * (price.replace("$",""));

                let new_price = price - discount_price;

                $('.total_amount').html('$'+new_price);

            }
            else
            {
                messageToaster('error', 'No coupon available', 'Failed');
            }
    });
}

</script>

@endsection
