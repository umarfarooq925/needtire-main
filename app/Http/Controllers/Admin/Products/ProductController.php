<?php

namespace App\Http\Controllers\Admin\Products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Brand;
use App\Models\Catalog;
use App\Models\Product;
use App\Models\ProductWareHouseStock;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Unique Products
        $db_one_atlanta = DB::connection('mysql2')->table('item')
            ->where('Alternate', '!=', '')
            ->where('avail1115628', '!=', '')
            ->orWhere('avail1119871', '!=', '')
            ->select(
                'Catalog',
                'Alternate',
                'brand',
                'description',
                'LongDescription',
                'PriceB',
                'avail1115628 as qty_one',
                'avail1119871 as qty_two',
                'Image0'
            )
            ->get();


        // $product_names = [];
        foreach ($db_one_atlanta as $item) {
            $brand_id =  $this->storeBrands($item);
            $this->storeProducts($item, $brand_id, 1);
            // $product_names[] = $item->Alternate;
        }

        // return $db_one_atlanta->count();

        // foreach($product_names as $name){
        //     $product_id = Product::where('name', $name)->pluck('id')->first();
        //     $wOne = DB::connection('mysql2')->table('item')
        //     ->where('Alternate',$name)
        //     ->where('avail1115628','!=','')
        //     ->orWhere('avail1119871','!=','')
        //     ->first();

        //     ProductWareHouseStock::create([
        //         'product_id' => $product_id,
        //         'wOne' => $wOne->avail1115628,
        //         'wTwo' => $wOne->avail1119871
        //     ]);

        // }



        $db_one_antonio = DB::connection('mysql3')->table('item')
            ->where('Alternate', '!=', '')
            ->where('avail1115704', '!=', '')
            ->orWhere('avail1117056', '!=', '')
            ->orWhere('avail252085', '!=', '')
            ->orWhere('avail1117630', '!=', '')
            ->select(
                'Catalog',
                'Alternate',
                'brand',
                'description',
                'LongDescription',
                'PriceB',
                'avail1115704 as qty_three',
                'avail1117056 as qty_four',
                'avail252085 as qty_five',
                'avail1117630 as qty_six',
                'Image0'
            )

            ->get();


            // return $db_one_antonio->count();

        foreach ($db_one_antonio as $item) {
            $brand_id =  $this->storeBrands($item);
            $this->storeProducts($item, $brand_id, 2);
            // $product_names[] = $item->Alternate;

        }

        // foreach($product_names as $name){

        //     $product_id = Product::where('name', $name)->pluck('id')->first();
        //     $wOne = DB::connection('mysql3')->table('item')
        //     ->where('Alternate',$name)
        //     ->where('avail1115704','!=','')
        //     ->orWhere('avail1117056','!=','')
        //     ->orWhere('avail252085','!=','')
        // ->orWhere('avail1117630','!=','')
        //     ->first();

        //     $checkIfItemExistInWareHouseStock = ProductWareHouseStock::where('product_id', $product_id)->first();

        //     if(is_null($checkIfItemExistInWareHouseStock)){
        //         ProductWareHouseStock::create([
        //             'product_id' => $product_id,
        //             'wThree' => $wOne->avail1115704,
        //             'wFour' => $wOne->avail1117056,
        //             'wFive' => $wOne->avail1117056,
        //             'wSix' => $wOne->avail1117630
        //         ]);
        //     }else{
        //         $checkIfItemExistInWareHouseStock->wThree = $wOne->avail1115704;
        //         $checkIfItemExistInWareHouseStock->wFour = $wOne->avail1117056;
        //         $checkIfItemExistInWareHouseStock->wFive = $wOne->avail1117056;
        //         $checkIfItemExistInWareHouseStock->wSix = $wOne->avail1117630;
        //         $checkIfItemExistInWareHouseStock->update();
        //     }

        //     $megaData[] = ['name' => $name,  ];
        // }




        return "Sucess";
    }


    /**Storing Brand Data*/
    protected function storeBrands($data)
    {
        $checkBrand = Brand::where('name', $data->brand)->first();

        if (is_null($checkBrand)) {
            $brand = Brand::create(['name' => $data->brand, 'slug' => \Str::slug($data->brand)]);
            return $brand->id;
        } else {
            return $checkBrand->id;
        }
    }

    /**Storing Product Data*/
    protected function storeProducts($data, $brand_id, $db)
    {

        $checkProduct = Product::where('name', $data->Alternate)->first();


            $product = [];

            if(is_null($checkProduct)){

            $product['brand_id'] = $brand_id;
            $product['catalog'] = $data->Catalog;
            $product['name'] = $data->Alternate;
            $product['slug'] = \Str::slug($data->Alternate);
            $product['description'] = $data->description;
            $product['long_description'] = $data->LongDescription;
            $product['price'] = $data->PriceB;
            if (isset($data->qty_one)) {
                $product['atlanta_qty'] = $data->qty_one;
            }
            if (isset($data->qty_two)) {
                $product['charlotte_qty'] = $data->qty_two;
            }
            if (isset($data->qty_three)) {
                $product['sanantonio_qty'] = $data->qty_three;
            }
            if (isset($data->qty_four)) {
                $product['dallas_qty'] = $data->qty_four;
            }

            if (isset($data->qty_five)) {
                $product['houston_qty'] = $data->qty_five;
            }
            if (isset($data->qty_six)) {
                $product['louisana_qty'] = $data->qty_six;
            }
            $total_qty = 0;
            if ($db == 1) {
                $total_qty += $data->qty_one + $data->qty_two;
                $product['atlanta_qty'] = $data->qty_one;
                $product['charlotte_qty'] = $data->qty_two;
            } else {
                $total_qty += $data->qty_three + $data->qty_four + $data->qty_five + $data->qty_six;
                $product['sanantonio_qty'] = $data->qty_three;
                $product['dallas_qty'] = $data->qty_four;
                $product['houston_qty'] = $data->qty_five;
                $product['louisana_qty'] = $data->qty_six;
            }

                $product['total_qty'] = $total_qty;
                $product = Product::create($product);
                /**Storing Images*/
                if ($data->Image0 != '') {
                    $product->image()->create(['filename' => $data->Image0]);
                }
            }
            else{

                $checkProduct->brand_id = $brand_id;
            $checkProduct->catalog = $data->Catalog;
            $checkProduct->name = $data->Alternate;
            $checkProduct->slug = \Str::slug($data->Alternate);
            $checkProduct->description = $data->description;
            $checkProduct->long_description = $data->LongDescription;
            $checkProduct->price = ($checkProduct->price > $data->PriceB) ? $checkProduct->price : $data->PriceB;
            if (isset($data->qty_one)) {
                $checkProduct->atlanta_qty = $data->qty_one;
            }
            if (isset($data->qty_two)) {
                $checkProduct->charlotte_qty = $data->qty_two;
            }
            if (isset($data->qty_three)) {
                $checkProduct->sanantonio_qty = $data->qty_three;
            }
            if (isset($data->qty_four)) {
                $checkProduct->dallas_qty = $data->qty_four;
            }

            if (isset($data->qty_five)) {
                $checkProduct->houston_qty = $data->qty_five;
            }
            if (isset($data->qty_six)) {
                $checkProduct->louisana_qty = $data->qty_six;
            }

            if ($db == 1) {
                $checkProduct->total_qty += $data->qty_one + $data->qty_two;
                $checkProduct->atlanta_qty = $data->qty_one;
                $checkProduct->charlotte_qty = $data->qty_two;
            } else {
                $checkProduct->total_qty += $data->qty_three + $data->qty_four + $data->qty_five + $data->qty_six;
                $checkProduct->sanantonio_qty = $data->qty_three;
                $checkProduct->dallas_qty = $data->qty_four;
                $checkProduct->houston_qty = $data->qty_five;
                $checkProduct->louisana_qty = $data->qty_six;
            }


            $checkProduct->update();
                 /**Storing Images*/
                if ($data->Image0 != '') {
                    $checkProduct->image()->update(['filename' => $data->Image0]);
                }
            }

        //   return $product;



    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
