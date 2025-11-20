<?php

namespace App\Http\Controllers\Web\Filter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Brand;

class FilterController extends Controller
{
    // Getting Filter Data

    public function getAllTire(Request $request)
    {
        $html = '';

        if ($request->input('search') == "") {
            $item = Product::with('image')->where('brand_id',2)->limit(6)->get();
            // dd($item);
        } else {
            $item = Product::with('image')->where('brand_id', $request->input('search'))->limit(6)->get();
        }


        // return $item;

        foreach ($item as $data) {

            $html .= '<div class="col-lg-4 col-md-6 grid-item grid-sizer cat-two"><div class="latest-car-item mb-40">
                            <div class="latest-car-thumb">
                            <a href="#">
                                <img src="https://peachtires.tirevault.net/DesktopModules/autobiz_vault/Thumbnail.ashx?IP=/Portals/2/WebSyncImages/'.$data->image->filename . '" >
                            </a>
                                <a href="#" class="btn book-btn">Add To Cart</a>
                            </div>
                                <div class="latest-car-content-wrap">
                                    <div class="latest-car-content">
                                        <h5><a href="' . url('product-detail/' . $data->id . '/' . $data->name) . '">' . $data->description . '</a></h5>

                                    </div>
                                    <div class="latest-car-meta">
                                        <ul>
                                            <li>MPN: ' . $data->name . '</li>
                                            <li><i class="fa-solid fa-copyright"></i> ' . $data->brand->name . '</li>

                                        </ul>
                                    </div>
                                    <div class="latest-car-bottom">
                                        <ul>
                                            <li class="rating">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </li>
                                            <li><span class="total">Total Price :</span><span class="price">$' . $data->price * 5 / 100 + $data->price . '</span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>';
        }
        return $html;
    }
}
