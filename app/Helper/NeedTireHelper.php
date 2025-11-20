<?php

namespace App\Helper;

use App\Models\BrandImage;
use App\Models\Width;
use App\Models\Cart;
use App\Models\Logo;
use App\Models\Pages;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\Null_;

class NeedTireHelper
{

    public function getData()
    {
        $data = [];

        $data['brandImgs'] = BrandImage::all();
        $data['width'] = Width::all();
        $data['cartItems'] = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $data['headerlogo'] = Logo::where('is_published', 'header')->first();
        $data['footerlogo'] = Logo::where('is_published', 'footer')->first();
        $data['products'] = Product::limit(15)->get();
        // dd($data);
        return $data;
    }

    public function getPages()
    {
        $data = [];

       $data = Pages::get();

        // dd($data);
        return $data;
    }
        function calculateTotalPrice($item_price,$shipping_price)
        {
            $price = 0;

            if($item_price > 0)
            {
                $percent_price = ($item_price * 5) / 100;
            }
            if($shipping_price != NULL)
            {
                $price = trim($shipping_price);
                $price = floatval(ltrim($price , '$'));
            }
            $total_price = $item_price + $percent_price + $price;
            return $total_price;
        }

}
