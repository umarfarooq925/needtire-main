<?php

namespace App\Http\Controllers\Web\Home;

use App\Models\Rim;
use App\Models\Blog;

use App\Models\Cart;
use App\Models\Logo;
use App\Models\Brand;
use App\Models\Ratio;
use App\Models\Width;
use App\Models\Review;
use App\Models\Slider;
use App\Models\Feature;
use App\Models\Product;
use App\Models\Category;
use App\Models\BrandImage;
use App\Models\VehicleSize;
use App\Models\Specificatio;
use Illuminate\Http\Request;
use App\Models\CategoryWidth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\CategoryRatio;
use App\Models\CategoryRim;
use App\Models\Pages;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Encryption\DecryptException;

class HomeController extends Controller
{
    /**  Calling Front View  **/

    public function __construct()
    {
        $this->specification =new Specificatio;
        $this->vehicle_size =new VehicleSize;
    }

    public function index()
    {
        $categories = Category::get();
        $brands = Brand::limit(16)->get();
        $feature = Feature::limit(4)->get();
        $slider = Slider::all();
        $year_list = VehicleSize::select('year')->distinct()->get();
        $blogs = Blog::with('category')->where('status',1)->latest()->take(3)->get();
        return view('web.home.index',get_defined_vars());
    }


    /**   Calling Product Listing Function  **/

    public function products()
    {

        $items = Product::with('image')->Simplepaginate(10);

        $specification = $this->specification;

        $shipping_details =  DB::table('shipping_prices')->get();

        return view('web.product.index',get_defined_vars());
    }

    /**   Calling Product Detail Function  **/

    public function productDetail($id,$name)
    {

        $item = Product::where('id',$id)->first();

        $comments = Review::with('user')->where('product_id',$id)
            ->where('status' ,1)
            ->get();
        $data =  $this->specification->getSpecificationByProductId($name);

        $specification = $this->specification;

        $shipping_prices =  DB::table('shipping_prices')->where('width', $data->width)
        ->where('ratio',$data->ratio)
        ->where('rim',$data->rim)
        ->first();

        $shipping_details =  DB::table('shipping_prices')->get();

        return view('web.product.product-detail',get_defined_vars());
    }


    /**  Search By Brand And Search By Item **/

    public function searchItem(Request $request)
    {
        $logo = Logo::first();
        $specification = $this->specification;
        $shipping_details =  DB::table('shipping_prices')->get();
        $cartItems = Cart::with('products')->where('user_id',Auth::id())->take(2)->get();
        $brandImgs = BrandImage::all();

        $search = $request->input('query') ? $request->input('query') : '';

        $data = [];

        $items = Product::with('image')->where('name', 'like', '%' . $search . '%')->get();

        $brands = Brand::with('products')->where('name', 'like', '%' . $search . '%')->get();




        foreach($items as $item){
            $data[] = $item;
        }

        foreach($brands as $brand){
            foreach($brand->products as $item){
                $data[] = $item;
            }
        }


        $items = $data;


        return view('web.search.index',get_defined_vars());


    }



    // match width id to in ratio and get width id all data in ratio

    public function getRatio(Request $request)
    {

            $width_id = $request->post('widthid');

            $data = Ratio::join('widths','ratios.width_id','widths.id')
            ->where('widths.width',$width_id)->get();

            $html = '<option value="0">Select Ratio</option>';

            foreach ($data as $list){
                $html.='<option value="'.$list->ratio.'">'.$list->ratio.'</option>';
            }



            return $html;
    }

    // match width_id && ratio_id in rim and get all ratio id in rim

    public function getRim(Request $request)
    {
        $ratio_id = $request->post('ratioid');
        $width = $request->input('width');

        $data = Rim::join('ratios','rims.ratio_id','ratios.id')
            ->join('widths','rims.width_id','widths.id')
            ->where('ratios.ratio',$ratio_id)
            ->where('widths.width',$width)
            ->get();

        $html = '<option value="0">Select Rim</option>';

        foreach ($data as $list){
            $html.='<option value="'.$list->rim.'">'.$list->rim.'</option>';
        }

        return $html;
    }



    /**   Home Page DropDown Search  **/

      public function searchBySize(Request $request)
      {

        // return "Heelo";

        // return $request->all();

          // Search Item Material
          $width = $request->width;
          $ratio = $request->ratio;
          $rim = $request->diameter;
          $specification = $this->specification;
          $shipping_details =  DB::table('shipping_prices')->get();

          $data = Specificatio::leftJoin('products','products.name','specificatios.product_id')
              ->where(['specificatios.width' => $width, 'specificatios.ratio' => $ratio, 'specificatios.rim' => $rim ])->Simplepaginate();

            return view('web.search.size-search',get_defined_vars());
      }




    /**  Calling brand listing Function ***/

    public function brands()
    {
        // $brands = Brand::with('BrandImage')->get();
        $brands = BrandImage::all();
        $specification = new Specificatio;
        $shipping_details =  DB::table('shipping_prices')->get();
        return view('web.brand.index',get_defined_vars());
    }

    /**   brand items List Accorfing to branda  **/

    public function brandsItems($id)
    {
        $products = Product::where('brand_id',$id)->Simplepaginate(15);
        $brand = Product::where('brand_id',$id)->first();

        return view('web.brand.brand-items',get_defined_vars());
    }


    /**  Show Details Against Category **/

    public function showCategory($id)
    {
        $specification = $this->specification;
        $shipping_details =  DB::table('shipping_prices')->get();
        $category = Category::where('id',$id)->first();
        // return $category;

        $width = CategoryWidth::where('category_id',$id)->get();
        return view('web.categoryDetail.index',get_defined_vars());
    }


    /**  Getting Category Ratio  **/

    public function getCategoryRatio(Request $request)
    {
        $categoryID = $request->categoryID;
        $id = $request->id;

        // return $id;

        // $data = CategoryRatio::where("category_id", $categoryID)->where("category_width_id",$id)->get();

        // $data = Rim::join('ratios','rims.ratio_id','ratios.id')
        //     ->join('widths','rims.width_id','widths.id')
        //     ->where('ratios.ratio',$ratio_id)
        //     ->where('widths.width',$width)
        //     ->get();

        $data = CategoryRatio::join('categories','category_ratios.category_id','categories.id')
                ->join('category_widths','category_ratios.category_width_id','category_widths.id')
                ->where('categories.category',$categoryID)
                ->where('category_widths.category_width',$id)->get();

        // return $data;



        $html = '<option value="0">Select Ratio</option>';

        foreach ($data as $list){
            $html.='<option value="'.$list->category_ratio.'">'.$list->category_ratio.'</option>';
        }

        return $html;

    }


    /**  GEtting Category Rims  **/


    public function getCategoryRim(Request $request)
    {
        // return "hello";
        $categoryID = $request->categoryID;
        $widthid = $request->widthid;
        $id = $request->id;

        return $request->all();

        $data = CategoryRim::join('categories','category_rims.category_id','categories.id')
        ->join('category_widths','category_rims.category_width_id','category_widths.id')
        ->join('category_ratios','category_rims.category_ratio_id','category_ratios.id')
        ->where('categories.category',$categoryID)
        ->where('category_widths.category_width',$widthid)
        ->where('category_ratios.category_ratio',$id)
        ->get();

        // return $data;



        $html = '<option value="0">Select Rim</option>';

        foreach ($data as $list){
            $html.='<option value="'.$list->category_rim.'">'.$list->category_rim.'</option>';
        }

        return $html;

    }





   public function getCompanyListByYear(Request $request)
    {
        try
        {
            $year = $request->year;

            $company_list = $this->vehicle_size->getVehicleCompanyByYear($year);

            $view = '<option value="0">Select Company</option>';

            foreach ($company_list as $rows){
                $view.='<option value="'.$rows->car_company.'">'.$rows->car_company.'</option>';
            }

            return $view;
        }
        catch(DecryptException $e)
        {

        }
    }

    public function getVehicleModelListByCompany(Request $request)
    {
        try
        {
            $company = $request->company;
            $year = $request->year;
            $model_list = $this->vehicle_size->getVehicleModelByCompany($company);

            $view = '<option value="0">Select Model</option>';

            foreach ($model_list as $rows){
                $view.='<option value="'.$rows->car_model.'">'.$rows->car_model.'</option>';
            }

            return $view;
        }
        catch(DecryptException $e)
        {

        }
    }


    public function getVehicleVariantListByModel(Request $request)
    {
        try
        {
            $model = $request->model;

            $variant_list = $this->vehicle_size->getVehicleVariantByModel($model);

            $view = '<option value="0">Select Variant</option>';

            foreach ($variant_list as $rows){
                $view.='<option value="'.$rows->varient.'">'.$rows->varient.'</option>';
            }

            return $view;
        }
        catch(DecryptException $e)
        {

        }
    }

    public function searchByVehicle(Request $request)
    {

        try
        {
            // Search Item Material
            $condition = [];

            $condition += ['year' => $request->year];

            $condition += ['car_model' => $request->model];

            $condition += ['car_company' => $request->company];

            $condition += ['varient' => $request->variant];

            $variant = $request->variant;

            $condition = $this->filterConditionalArray($condition);

            $vehicle_data =   $this->vehicle_size->getVehicleSize($condition[0]);

            return view('web.search.vehicle-search',get_defined_vars());
        }
        catch(DecryptException $e)
        {

        }


    }

    public function filterConditionalArray($array)
    {
        $title = "";

        foreach ($array as $key => $value)
        {
            if($value == "0")
            {
                unset($array[$key]);
            }
            else
            {
                $title.=ucwords($value).' ';
            }
       }
       return [$array,$title];
    }

    public function aboutUs()
    {
        $page = new Pages;

        $page = $page->where('slug', 'about-us')->first();

        return view('web.custom_pages.about_us',get_defined_vars());
    }

    public function termsOfUse()
    {
        $page = new Pages;

        $page = $page->where('slug', 'terms-of-use')->first();

        return view('web.custom_pages.terms_and_conditions',get_defined_vars());
    }

    public function privacyPolicy()
    {
        $page = new Pages;

        $page = $page->where('slug', 'privacy-policy')->first();

        return view('web.custom_pages.terms_and_conditions',get_defined_vars());
    }
     public function returnPolicy()
    {
        $page = new Pages;

        $page = $page->where('slug', 'return-policy')->first();

        return view('web.custom_pages.terms_and_conditions',get_defined_vars());
    }




    /** BLogs List Function **/

    public function blog()
    {
        $specification = $this->specification;
          $shipping_details =  DB::table('shipping_prices')->get();
        $blogs = BLog::where('status',1)->get();
        return view('web.blog.index',get_defined_vars());
    }


    public function blogDetail($slug)
    {
        $specification = $this->specification;
        $shipping_details =  DB::table('shipping_prices')->get();
        $blog = BLog::where('slug',$slug)->first();
        return view('web.blog.detail',get_defined_vars());
    }

}
