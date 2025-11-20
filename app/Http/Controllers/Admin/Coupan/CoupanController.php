<?php

namespace App\Http\Controllers\Admin\Coupan;

use App\Http\Controllers\Controller;
use App\Models\CoupanCategories;
use App\Models\Product;
use Illuminate\Http\Request;


class CoupanController extends Controller
{
    //Coupan List Function

    public function index()
    {
        $coupan =  CoupanCategories::orderBy('id', 'desc')->get();
        return view('admin.coupan.index',get_defined_vars());
    }


    // Create form Of Coupan

    public function create()
    {
        $products = Product::all();
        return view('admin.coupan.create',get_defined_vars());
    }


    // Store Function of Coupan
    public function store(Request $request)
    {
        $request->validate([
            'coupan_name' => 'required',
            'coupan_discount_price' => 'required',
        ]);

        // Checking Coupan name Exits or not
            $form_collect = $request->input();
        $checkCoupan = CoupanCategories::where('coupan_name',$request->input('coupan_name'))->first();

        if($checkCoupan){
            return back()->with('error','Coupan Already Exists');
        }else
        {
            $data = new CoupanCategories;

            if(isset($form_collect['product_id']))
            {
                $data->product_id = $request->input('product_id');

            }
            $data->coupan_name = $request->input('coupan_name');
         
            $data->coupan_image = $request->hasFile('coupan_image') ? $request->file('coupan_image')->store('coupan', 'public')  : '';
            $data->coupan_discount_price = $request->input('coupan_discount_price');

        // dd($data);
        $data->save();
        return redirect('admin/coupan')->with('success','Coupan has Been Created Successfully');
        }
    }

    // Deactivate the Coupan Function

    public function delete($id)
    {
        $data = CoupanCategories::where('id',$id)->first();
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }
        // dd($data);
        $data->update();
        return back()->with('error','Coupan Status has Been Updated Successfully');
    }

    public function getCouponInfo(Request $request)
    {
        $coupon = $request->coupon;

        $curr_coupon = CoupanCategories::where('coupan_name' , $coupon)->first();

        if(isset($curr_coupon->id))
        {
            return $curr_coupon;
        }
        else
        {
            return 0 ;
        }
    }
}
