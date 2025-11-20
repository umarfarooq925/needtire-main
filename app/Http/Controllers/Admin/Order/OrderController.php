<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use Auth;
use Illuminate\Contracts\Encryption\DecryptException;

class OrderController extends Controller
{
    //Orders LIst
    public function allOrders()
    {
        $orders = Order::where('status','0')->get();
        return view('admin.orders.order',get_defined_vars());
    }

    // View Order

    public function viewOrder($id)
    {
        $orders = Order::where('id',$id)->first();
        return view('admin.orders.viewOrder',get_defined_vars());
    }

    // Update the Order from

    public function updateOrder(Request $request,$id)
    {
        $orders = Order::find($id);
        $orders->status = $request->input('order_status');
        $orders->tracking_no = $request->input('tracking_no');
        $orders->shiping_method = $request->input('shiping_method');
        $orders->update();
        return redirect('admin/orders')->with('success',"Orders Update Successfully");
    }


    // Dispatch Orders list

    public function deliver()
    {
        $orders = Order::where('status','1')->get();
        return view('admin.orders.dispatch.index',get_defined_vars());
    }

    // Dispatch Order View

    public function orderView($id)
    {
        $orders = Order::where('id',$id)->where('status', '1')->first();
        return view('admin.orders.viewOrder',get_defined_vars());
    }

 

}
