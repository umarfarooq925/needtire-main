<?php

namespace App\Http\Controllers\Web\Static;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BrandImage;
use App\Models\Cart;

use Illuminate\Support\Facades\Auth;

class StaticController extends Controller
{
    // Speed Rating Chart FUnction

    public function speedRating()
    {
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $brandImgs = BrandImage::all();

        return view('web.staticPages.speed-rating-chart',get_defined_vars());
    }

    // cancel Order

    public function cancelOrder()
    {
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $brandImgs = BrandImage::all();
        return view('web.staticPages.cancel-order',get_defined_vars());
    }

    // modify Order

    public function modify()
    {
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $brandImgs = BrandImage::all();
        return view('web.staticPages.modify-order',get_defined_vars());
    }


    // Return Tire
    public function returnTire()
    {
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $brandImgs = BrandImage::all();
        return view('web.staticPages.return-tire',get_defined_vars());
    }

    // Retrun Policy

    public function Policy()
    {
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $brandImgs = BrandImage::all();
        return view('web.staticPages.return-policy',get_defined_vars());
    }
}
