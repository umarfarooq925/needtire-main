<?php

namespace App\Http\Controllers\Web\Dropshipper;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Dropshipper;
use App\Models\BrandImage;
use App\Models\Cart;
use App\Models\Logo;
Use Auth;

class DropshipperController extends Controller
{
    /**  Dropshipper Form Function   **/

    public function index()
    {
        $logo = Logo::first();

        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $brandImgs = BrandImage::all();
        return view('web.dropshipper.dropshipper',get_defined_vars());
    }

     /** sSubmitting Dropshipper Form Function   **/

     public function submitForm(Request $request)
     {
        /** validation  **/

        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'st_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'post_code' => ['required', 'string', 'max:255'],
            'state_province' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'number' => ['required', 'string', 'max:255'],
            'find_us' => ['required', 'string', 'max:255'],
            'info' => ['required'],
            'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
        ]);

        $data = $request->all();
        $dropshipper = Dropshipper::create($data);
        return back()->with('message','Thanks! For Contacting Us. We will Contact You Soon');
     }
}
