<?php

namespace App\Http\Controllers\Admin\Category;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\CategoryRatio;
use App\Http\Controllers\Controller;
use App\Models\CategoryWidth;


class CategoryRatioController extends Controller
{
    /**  All Category Ratio Function with Category id **/

    public function index()
    {
        $categoryRatio = CategoryRatio::all();
        return view('admin.category.ratio.index',get_defined_vars());
    }


    /**   Add new Category Ratio  Function   **/

    public function create()
    {
        $categories = Category::all();
        $categoryWidth = CategoryWidth::all();
        return view('admin.category.ratio.create',get_defined_vars());
    }


    // Geeting Width Against Category

    public function categoryWidth(Request $request)
    {
        $category_id = $request->post('categoryid');

       $data = CategoryWidth::where('category_id',$category_id)->get();
    //    dd($data);


        $html = '<option value="0">Select Category Width</option>';

        foreach ($data as $list){
            $html.='<option value="'.$list->id.'">'.$list->category_width.'</option>';
        }

        return $html;
    }





    /** Storing Category Ratio With Foreign ID Category **/

    public function store(Request $request)
    {
        $data = new CategoryRatio;
        $data->category_id = $request->input('category_id');
        $data->category_width_id = $request->input('category_width_id');
        $data->category_ratio = $request->input('category_ratio');
        $data->save();
       return redirect('/admin/category-ratio')->with('success','Category Ratio has been Created Successfully');
    }

    /**  Edit category Ratio With Foreign ID  **/

    public function edit($id){
        $categories = Category::all();
        $data = CategoryRatio::with('category')->where('id',$id)->first();
        return view('admin.category.ratio.edit',get_defined_vars());
    }

    /**  Categoy Ratio Update  **/

    // public function update($id)
    // {

    //     $data = CategoryRatio::whereId($id)->update();
    //     dd($data);
    // }

    /** Deleting Category Ratio Function **/

    public function delete($id)
    {
        $data = CategoryRatio::where('id',$id)->first();
        $data->delete();
        return back()->with('error','Category Ratio Has Been Deleted Succeffully');
    }




}
