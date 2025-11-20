<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class VehicleSize extends Model
{
    use HasFactory;

    public function getVehicleCompanyByYear($year)
    {
        return VehicleSize::select('car_company')->where('year',$year)->distinct()->get();
    }

    public function getVehicleModelByCompany($company)
    {
        return VehicleSize::select('car_model')->where('car_company',$company)->distinct()->get();
    }

    public function getVehicleVariantByModel($model)
    {
        return VehicleSize::select('varient')->where('car_model',$model)->get();
    }
    
    public function getVehicleSize($condition)
    {
        $vehicle = VehicleSize::where($condition)->first();

        if(isset($vehicle->id))
        {
            $detail =  DB::table('shipping_prices')->select('width','ratio','rim')->where('product_description' , $vehicle->size)->first();

            return Specificatio::join('products','products.name','specificatios.product_id')
            ->where('specificatios.width',$detail->width)
            ->where('specificatios.ratio',$detail->ratio)
            ->where('specificatios.rim',$detail->rim)
            ->get();
               
        } 
    }

  
}
