@extends('layouts.web_layout')

@section('content')

@php
    $months = array(1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec');
@endphp
<!-- Company Overview section START -->
<section class="container-fluid inner-Page" style="margin-top: 10rem">
    <div class="card-panel">
        <div class="media wow fadeInUp" data-wow-duration="1s">
            <div class="companyIcon">
            </div>
            <div class="media-body">

                <div class="container">
                    @if(session('success_msg'))
                    <div class="alert alert-success fade in alert-dismissible show">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                         <span aria-hidden="true" style="font-size:20px">×</span>
                        </button>
                        {{ session('success_msg') }}
                    </div>
                    @endif
                    @if(session('error_msg'))
                    <div class="alert alert-danger fade in alert-dismissible show">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                          <span aria-hidden="true" style="font-size:20px">×</span>
                        </button>
                        {{ session('error_msg') }}
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <h1>Payment</h1>
                        </div>
                    </div>
                    <form id="payment-card-info" method="post" action="{{ route('dopay.online') }}">
                    @csrf
                    <div class="row">
                       
                        <div class="col-md-8 mb-3">
                    
                            <div class="card shadow">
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
                                            <label class="col-form-label font-weight-bold" >Postal code <i style = "color:red;">*</i></label>
                                                <input type="text"  class="form-control form-control-sm" name="postal_code" value="">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                            <label class="col-form-label font-weight-bold" >Email <i style = "color:red;">*</i></label>
                                                <input type="text"  class="form-control form-control-sm" name="email" value="{{ Auth::user()->email }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                            <label class="col-form-label font-weight-bold" >Phone <i style = "color:red;">*</i></label>
                                                <input type="text"  class="form-control form-control-sm" name="number" value="{{ Auth::user()->number }}">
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
                            </div>

                        </div>
                        <div class="col-md-4">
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
                                                    <td>${{ $item->price }}</td>
                                                </tr>
                                                @php
                                                    $total +=  $item->price * $item->prod_qty; 
                                                @endphp
                                                
                                            @endforeach
                                            <tr>
                                                <td colspan="2"> <input type="text" name="coupon" class="form-control form-control-sm coupon" id=""> </td>
                                                <td><a href="" class="btn btn-sm btn-info"  style="padding:8px;" onclick="getCouponPercentage(event,this)"> <i class="fa fa-plus"></i> Coupon</a></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>Total Price:</td>
                                                <td> <h4>${{ $total }}</h4></td>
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
                        </div>
 

                        <div class="col-xs-12 col-md-12 mb-3">
                            <div class="card card-shadow" style="background: lightgreen;">
                                <div class="card-header">
                                    Card Details
                                </div>
                                <div class="card-body">
                                <div class="creditCardForm">
                                    <div class="payment">
                                      
                                            <div class="row">
                                                <div class="form-group owner col-md-8">
                                                    <label for="owner">Owner</label>
                                                    <input type="text" class="form-control" id="owner" name="owner" value="{{ old('owner') }}" required>
                                                    <span id="owner-error" class="error text-red">Please enter owner name</span>
                                                </div>
                                                <div class="form-group CVV col-md-4">
                                                    <label for="cvv">CVV</label>
                                                    <input type="number" class="form-control" id="cvv" name="cvv" value="{{ old('cvv') }}" required>
                                                    <span id="cvv-error" class="error text-red">Please enter cvv</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-8" id="card-number-field">
                                                    <label for="cardNumber">Card Number</label>
                                                    <input type="text" class="form-control" id="cardNumber" name="cardNumber" value="{{ old('cardNumber') }}" required>
                                                    <span id="card-error" class="error text-red">Please enter valid card number</span>
                                                </div>
                                                <div class="form-group col-md-4" >
                                                    <label for="amount">Amount</label>
                                                    <input type="number" class="form-control" id="amount" name="amount" min="1" value="{{ $total }}" required>
                                                    <span id="amount-error" class="error text-red">Please enter amount</span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6" id="expiration-date">
                                                    <label>Expiration Date</label><br/>
                                                    <select class="form-control" id="expiration-month" name="expiration-month" style="float: left; width: 100px; margin-right: 10px;">
                                                        @foreach($months as $k=>$v)
                                                            <option value="{{ $k }}" {{ old('expiration-month') == $k ? 'selected' : '' }}>{{ $v }}</option>
                                                        @endforeach
                                                    </select>
                                                    <select class="form-control" id="expiration-year" name="expiration-year"  style="float: left; width: 100px;">

                                                        @for($i = date('Y'); $i <= (date('Y') + 15); $i++)
                                                        <option value="{{ $i }}">{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-6" id="credit_cards" style="margin-top: 22px;">
                                                    <img src="{{ asset('images/visa.jpg') }}" id="visa">
                                                    <img src="{{ asset('images/mastercard.jpg') }}" id="mastercard">
                                                    <img src="{{ asset('images/amex.jpg') }}" id="amex">
                                                </div>
                                            </div>

                                            <br/>
                                            <div class="form-group" id="pay-now">
                                                <button type="submit" class="btn btn-success themeButton" id="confirm-purchase">Confirm Payment</button>
                                            </div>
                                    </div>
                                </div>
                                </div>
                                
                            </div>
                        </div>
                                         
                    
                    </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
    <div class="clearfix"></div>
</section>
@endsection

@section('script')

<script>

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