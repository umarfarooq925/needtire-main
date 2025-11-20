<?php

namespace App\Http\Controllers\Web\Cart;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\BrandImage;
use App\Models\LeaseDetails;
use App\Models\Logo;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Toastr;

class CartController extends Controller
{
    //
    public function __construct()
    {
        parent::setResponse(false, 'Request failed.');
        $this->cart = new Cart;
    }
    // Add to cart View & Display CartItems

    public function cart()
    {


        $items = Cart::where('user_id', Auth::user()->id)->get();

        return view('web.shoping.cart', get_defined_vars());
    }

    // add to cart function

    public function addCartProcess(Request $request)
    {
        if (Auth::check()) {
            $data = ['status' => false, 'message' => ''];
            // dd($request->input());
            // Getting Quanttiy

            $quantity = $request->prod_qty;
            $product = new Product;

            $product = $product->getWarehouseProduct($request->product_id);
            // checking quantity
            if ($quantity > 0 && $quantity <= $product->total_qty) {
                if ($product->atlanta_qty >= $quantity) {
                    $product->atlanta_qty = $product->atlanta_qty - $quantity;
                    $warehouse = 'Atlanta';
                    $data = ['status' => true, 'message' => 'Product added to cart'];
                } else if ($product->charlotte_qty >= $quantity) {
                    $product->charlotte_qty = $product->charlotte_qty - $quantity;
                    $warehouse = 'Charlotte';

                    $data = ['status' => true, 'message' => 'Product added to cart'];
                } else if ($product->louisana_qty >= $quantity) {
                    $product->louisana_qty = $product->louisana_qty - $quantity;
                    $warehouse = 'Louisana';

                    $data = ['status' => true, 'message' => 'Product added to cart'];
                } else if ($product->sanatonio_qty == $quantity) {
                    $product->sanatonio_qty = $product->sanatonio_qty - $quantity;
                    $warehouse = 'Sanatonio';

                    $data = ['status' => true, 'message' => 'Product added to cart'];
                } else if ($product->houston_qty == $quantity) {
                    $product->houston_qty = $product->houston_qty - $quantity;
                    $warehouse = 'Houston';

                    $data = ['status' => true, 'message' => 'Product added to cart'];
                } else if ($product->dallas_qty == $quantity) {
                    $product->dallas_qty = $product->dallas_qty - $quantity;
                    $warehouse = 'Dallas';

                    $data = ['status' => true, 'message' => 'Product added to cart'];
                } else {

                    $data = ['status' => false, 'message' => 'Requested quantity not available'];
                }
                $product->total_qty = $product->total_qty - $quantity;

                $product->update();
                //     $produuctQty = Product::where('id',$request->product_id)
                //         ->where('atlanta_qty',  $checkQuntity)->first();

                //    if($produuctQty){

                //         dd($produuctQty);

                //    }

                // ckecing Quantity In WeareHouse

                $cartitem = new Cart;
                $cartitem->user_id = Auth::id();
                $cartitem->product_id = $request->product_id;
                $cartitem->prod_qty = $request->prod_qty;
                $cartitem->warehouse = $warehouse;
                $cartitem->price = $request->price * $cartitem->prod_qty;
                $cartitem->save();
            } else {

                $data = ['status' => false, 'message' => 'Invalid Quantity of product'];
            }
        } else {

            $data = ['status' => false, 'message' => 'Login to Proceed'];
        }
        return $data;
    
    
    }

    // Delete Process

    public function deleteprocess(Request $request)
    {
        try {
            $response = ['status' => false, 'message' => ''];

            $cart = $this->cart->getCartById($request->id);
            // dd($cart);
            $product = new Product;
            $product = $product->getProductById($cart->product_id);

            if (isset($product->id)) {
                if ($cart->warehouse == "Atlanta") {
                    $product->atlanta_qty = $product->atlanta_qty + $cart->prod_qty;
                } else if ($cart->warehouse == "Charlotte") {
                    $product->charlotte_qty = $product->charlotte_qty + $cart->prod_qty;
                } else if ($cart->warehouse == "Louisana") {
                    $product->louisana_qty = $product->louisana_qty + $cart->prod_qty;
                } else if ($cart->warehouse == "Sanatonio") {
                    $product->sanatonio_qty = $product->sanatonio_qty + $cart->prod_qty;
                } else if ($cart->warehouse == "Houston") {
                    $product->houston_qty = $product->houston_qty + $cart->prod_qty;
                } else if ($cart->warehouse == "Dallas") {
                    $product->dallas_qty = $product->dallas_qty + $cart->prod_qty;
                }

                $product->total_qty = $product->total_qty + $cart->prod_qty;
                $product->update();

                $data = DB::table('carts')->where('id', $request->id)->delete();

                if ($data == 1) {
                    $response = ['status' => true, 'message' => 'Product deleted successfully'];
                }
            }
        } catch (DecryptException $e) {
        }

        return $response;
    }

    // Check Out Process

    public function checkoutProcess()
    {
        $logo = Logo::first();

        $brandImgs = BrandImage::all();
        $cartItems = Cart::where('user_id', Auth::id())->take(2)->get();
        $items = Cart::where('user_id', Auth::id())->get();
        return view('web.shoping.checkout', get_defined_vars());
    }

    // Place Order
    public function storeOrderDetails(Request $request)
    {
        try {

            // $request->validate([

            //     'lease_no'       =>     'required'

            // ]);

            $form_collect = $request->input();
            // dd($form_collect);
            $orders = new Order;

            $order =  $orders->storeOrderDetails($form_collect);

            $cartItems = Cart::where('user_id', Auth::id())->get();

            foreach ($cartItems as $items) {
                OrderItem::create([
                    'user_id' => Auth::id(),
                    'order_id' => $order->id,
                    'product_id' => $items->product_id,
                    'prod_qty' => $items->prod_qty,
                    'price' => $items->price,
                ]);
            }

            $cartItems = Cart::where('user_id', Auth::id())->get();

            Cart::destroy($cartItems);

            $lease_details = new LeaseDetails;
            $lease_details->order_id = $order->id;
            $lease_details->lease_no = $form_collect['lease_no'];

            $lease_details->save();

            if (isset($lease_details->id)) {
                $data = ['status' => true, 'message' => 'Order submitted successfully'];
            }
        } catch (DecryptException $e) {
        }
        return $data;
    }
    public function placeOrder(Request $request)
    {
        $order = new Order;
        $this->extracted($request, $order);
        $order->user_id = Auth::id();
        $order->order_no = rand(1111, 9999);

        $order->save();
        $cartItems = Cart::where('user_id', Auth::id())->get();

        foreach ($cartItems as $items) {
            OrderItem::create([
                'user_id' => Auth::id(),
                'order_id' => $order->id,
                'product_id' => $items->product_id,
                'prod_qty' => $items->prod_qty,
                'price' => $items->price,
            ]);

            // Minus the QTY with Actual Product QTY
            $prod = Product::where('id', $items->product_id)->first();
            $prod->qty = $prod->qty - $items->product_id;
            $prod->update();
        }

        if (Auth::user()->st_address == '') {
            $user = User::where('id', Auth::id())->get();
            $this->extracted($request, $user);
            $user->update();
        }
        $cartItems = Cart::where('user_id', Auth::id())->get();
        Cart::destroy($cartItems);
        return redirect('/products');
    }

    /**
     * @param Request $request
     * @param $user
     * @return void
     */
    public function extracted(Request $request, $user): void
    {
        $user->first_name = $request->input('first_name');
        $user->last_name = $request->input('last_name');
        $user->country = $request->input('country');
        $user->city = $request->input('city');
        $user->state_province = $request->input('state_province');
        $user->number = $request->input('number');
        $user->st_address = $request->input('st_address');
    }



    // my orders list for user
    public function orders()
    {
        $logo = Logo::first();

        $brandImgs = BrandImage::all();
        $cartItems = Cart::where('user_id', Auth::id())->take(2)->get();
        $orders = Order::where('user_id', Auth::id())->get();
        return view('web.shoping.myorder.myorder', get_defined_vars());
    }

    // view Specific Order

    public function viewOrder($id)
    {
        $logo = Logo::first();
        $brandImgs = BrandImage::all();
        $cartItems = Cart::where('user_id', Auth::id())->take(2)->get();
        $data = Order::where('id', $id)->where('user_id', Auth::id())
            ->first();
        return view('web.shoping.myorder.viewOrder', get_defined_vars());
    }
}
