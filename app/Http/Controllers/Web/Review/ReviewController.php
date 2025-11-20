<?php

namespace App\Http\Controllers\Web\Review;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;

use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    //

    public function submitReview(Request $request)
    {

        $data = new Review;
        $data->user_id = Auth::user()->id;
        $data->review = $request->input('review');
        $data->product_id = $request->input('product_id');
        $data->save();
        return back()->with('message','Thanks! For Your FeedBack');

    }




    /**  Dispaly FAQ in FrontEnd **/

    public function faq()
    {
        $faq = FAQ::where('status',1)->get();
        return view('web.faq.index',get_defined_vars());
    }
}
