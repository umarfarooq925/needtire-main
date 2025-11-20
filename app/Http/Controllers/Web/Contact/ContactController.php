<?php

namespace App\Http\Controllers\Web\Contact;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Contact;
use App\Models\Newsletter;

use App\Models\BrandImage;
use App\Models\Cart;
use App\Models\Logo;

use Auth;

class ContactController extends Controller
{
    //// show Contact Form

    public function index()
    {
        $logo = Logo::first();

        $brandImgs = BrandImage::all();
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();

        return view('web.contact.index',get_defined_vars());
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
            'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
        ]);

        $data = new Contact;
        $data->name = $request->input('name');
        $data->email = $request->input('email');
        $data->message = $request->input('message');

        $data->save();
        return back()->with('success','Thanks For Contacting Us We will Get Back To you Soon');

    }



    // News Letter subscription

    public function newsletter(Request $request)
    {

        $request->validate([
            'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
        ]);

        $brandImgs = BrandImage::all();
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $data = new Newsletter;
        $data->email = $request->input('email');
        $data->save();
        return back();
    }
}
