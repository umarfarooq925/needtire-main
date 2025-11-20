<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use DB;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'country',
        'city',
        'number',
        'st_address',
        'status',
        'message',
        'order_no',
        'shipping_method',
        'tracking_no',

    ];

    public function storeOrderDetails($object)
        {
            return DB::transaction(function() use ($object){

                $order = new Order;
                $order->first_name = $object['first_name'];
                $order->last_name = $object['last_name'];
                $order->country = $object['country'];
                $order->city = $object['city'];
                $order->company_name = $object['company_name'];
                $order->number = $object['number'];
                $order->postal_code = $object['postal_code'];
                $order->email = $object['email'];
                $order->st_address = $object['st_address'];
                if(isset($object['card_number']))
                {
                    $order->card_no = $object['card_number'];

                }
                if(isset($object['cvv']))
                {
                    $order->cvv = $object['cvv'];

                }
                if(isset($object['expiry_date']))
                {
                    $order->expiry_date = $object['expiry_date'];

                }
                $order->user_id = Auth::id();
                $order->order_no = rand(1111,9999);
// dd($order);
                $order->save();

                return with($order);

            });



        }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
