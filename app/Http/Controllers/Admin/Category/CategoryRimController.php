<?php

namespace App\Http\Controllers\Admin\Category;

use App\Models\Category;
use App\Models\CategoryRim;
use Illuminate\Http\Request;
use App\Models\CategoryRatio;
use App\Models\CategoryWidth;
use App\Http\Controllers\Controller;

class CategoryRimController extends Controller
{
    /**  All Category Rim Function with Category id **/

    public function index()
    {
        $categoryRim = CategoryRim::all();
        return view('admin.category.rim.index',get_defined_vars());
    }


    /**   Add new Category Rim  Function   **/

    public function create()
    {
        $categories = Category::all();
        // $categoryWidth = CategoryWidth::all();
        // $categoryRatio = CategoryRatio::all();
        return view('admin.category.rim.create',get_defined_vars());
    }

    // getting width against Category ID

    public function categoryWidth(Request $request)
    {
        // dd("Helo");
        $category_id = $request->post('categoryid');

       $data = CategoryWidth::where('category_id',$category_id)->get();
    //    dd($data);


        $html = '<option value="0">Select Category Width</option>';

        foreach ($data as $list){
            $html.='<option value="'.$list->id.'">'.$list->category_width.'</option>';
        }

        return $html;
    }


    // getting ratio Against Width

    public function categoryRatio(Request $request)
    {
        $Width_id = $request->post('widthid');
        // dd($Width_id);
        $data = CategoryRatio::where('category_width_id',$Width_id)->get();

         $html = '<option value="0">Select Category Ratio</option>';

         foreach ($data as $list){
             $html.='<option value="'.$list->id.'">'.$list->category_ratio.'</option>';
         }

         return $html;
    }

    /** Storing Category Rim With Foreign ID Category **/

    public function store(Request $request)
    {
        $data = new CategoryRim;
        $data->category_id = $request->input('category_id');
        $data->category_width_id = $request->input('category_width_id');
        $data->category_ratio_id = $request->input('category_ratio_id');
        $data->category_rim = $request->input('category_rim');
        $data->save();
       return redirect('/admin/category-rim')->with('success','Category Rim has been Created Successfully');
    }

    /**  Edit category Rim With Foreign ID  **/

    public function edit($id){
        $categories = Category::all();
        $data = CategoryRim::with('category')->where('id',$id)->first();
        return view('admin.category.rim.edit',get_defined_vars());
    }

    /**  Categoy Rim Update  **/

    // public function update($id)
    // {

    //     $data = CategoryRim::whereId($id)->update();
    //     dd($data);
    // }

    /** Deleting Category Rim Function **/

    public function delete($id)
    {
        $data = CategoryRim::where('id',$id)->first();
        $data->delete();
        return back()->with('error','Category Rim Has Been Deleted Succeffully');
    }
}
