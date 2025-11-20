<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Models\User;
use App\Models\Brand;

use App\Models\Order;
use App\Models\Review;


/** Models **/
use App\Models\Contact;
use App\Models\Product;
use App\Models\BrandImage;
use App\Models\Newsletter;
use App\Models\Dropshipper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;


class AdminController extends Controller
{

    /** Admin Login Function **/

    public function adminLogin(Request $request)
    {
        if($request->isMethod('post')){
            $data = $request->all();


            // Validation in AdminLogin Form

            $request->validate([
                'email' => 'required|email|max:255',
                'password' => 'required'
            ]);

            // Auth Admin Condition

            if(Auth::guard('admin')->attempt(['email'=>$data['email'],'password'=>$data['password']])){
                return redirect('/admin/dashboard');
            }
            else{
                Session::flash('message','Invalid User Name & Password');
                return redirect('/admin');
            }
        }

        return view('admin.login.login');
    }




    // logout Admin Panel

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/admin');
    }



    /**  Dashsboard Function  **/

    public function dashboard()
    {
        $totalOrders = Order::count();
        $dispatched = Order::where('status',1)->count();
        $pending = Order::where('status',0)->count();
        return view('admin.dashboard.dashboard',get_defined_vars());
    }




    /**  brand List Function  **/
    public function brandList()
    {
        $brands = Brand::with('BrandImage')->Simplepaginate(20);
        return view('admin.brand.brand',get_defined_vars());

    }

    /**  Geetting Brand ID For Storing Image  **/
    public function brandImg($id)
    {
        $brand = Brand::where('id',$id)->first();
        return view('admin.brand.brand-img.brandimg',get_defined_vars());
    }

    /** Storing Image of Brand **/
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required'
        ]);


          BrandImage::create([
            'brand_id' => $request->input('brand_id'),
            'image' => $request->hasFile('image') ? $request->file('image')->store('Brand', 'public')  : ''
            ]);

        return redirect('/admin/brand-list')->with('success','Your Image Has Been Uploaded Successfully');




    }

    /** Deleting Image Of Brand **/

    public function delete($id)
    {
        $data = BrandImage::where('brand_id')->first();
        if($data != null){
            $data->delete();
            return back()->with('error','Your Image has Been Deleted Successfully');
        }


    }

    /**  brand List Function  **/
    public function brandItem($id)
    {
        $items = Product::where('brand_id',$id)->Simplepaginate(20);
        return view('admin.brand.brand-items',get_defined_vars());

    }

    /**  Product List Function  **/
    public function productList()
    {

        return view('admin.product.product',get_defined_vars());
    }


     /** Website Register Users List Users List Function  **/
     public function usersList()
    {
         $users = User::Simplepaginate(20);
         return view('admin.client.user',get_defined_vars());
    }


     /** Website Dropshipper Users List Users List Function  **/
     public function dropshipperList()
    {
         $dropshippers = Dropshipper::Simplepaginate(20);
         return view('admin.client.dropshipper',get_defined_vars());
    }


    /** Website Newssletter Function  **/

    public function getNewsletter()
    {
        $data = Newsletter::all();
        return view('admin.client.newsletter',get_defined_vars());
    }





    /** Website Clients Contact Function  **/
    public function allQuerries()
    {
         $contacts = Contact::Simplepaginate(20);
         return view('admin.client.querry',get_defined_vars());
    }

     /** Website Users  Product Comment (Review) Function  **/
     public function allComments()
    {
         $reviews = Review::Simplepaginate(20);
         return view('admin.product-review.review',get_defined_vars());
    }

    // Activate the Comment

    public function commentActive($id)
    {
        $data = Review::where('id',$id)->first();
        if($data->status == 0){
            $data->status = 1;
        }else{
            $data->status = 0;
        }

        $data->update();
        return back()->with('succes','Comment Has Been Activated');
    }


    // Datatable product list

    public function getDatatableProjects(Request $request)
    {

        $count = 0;

        if($request->ajax())
        {
            $count   = 0;

            $product_list = Product::get();

            return DataTables::of($product_list)



            ->addColumn('count', function($product_list) use(&$count){
                return strval(++$count);
            })

            ->addColumn('brand_name', function($product_list){
                return $product_list->brand->name;
            })
            ->rawColumns(['count','brand_name'])

            ->make(true);
        }


    }




}
