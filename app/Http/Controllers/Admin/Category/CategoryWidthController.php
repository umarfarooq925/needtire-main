<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryWidth;
use Illuminate\Http\Request;

class CategoryWidthController extends Controller
{
    /**  All Category Width Function with Category id **/

    public function index()
    {
        $categoryWidth = CategoryWidth::all();
        return view('admin.category.width.index',get_defined_vars());
    }


    /**   Add new Category Width  Function   **/

    public function create()
    {
        $categories = Category::all();
        return view('admin.category.width.create',get_defined_vars());
    }

    /** Storing Category Width With Foreign ID Category **/

    public function store(Request $request)
    {
        $data = new CategoryWidth;
        $data->category_id = $request->input('category_id');
        $data->category_width = $request->input('category_width');
        $data->save();
       return redirect('/admin/category-width')->with('success','Category Width has been Created Successfully');
    }

    /**  Edit category Width With Foreign ID  **/

    public function edit($id){
        $categories = Category::all();
        $data = CategoryWidth::with('category')->where('id',$id)->first();
        return view('admin.category.width.edit',get_defined_vars());
    }

    /**  Categoy Width Update  **/

    // public function update($id)
    // {

    //     $data = CategoryWidth::whereId($id)->update();
    //     dd($data);
    // }

    /** Deleting Category Width Function **/

    public function delete($id)
    {
        $data = CategoryWidth::where('id',$id)->first();
        $data->delete();
        return back()->with('error','Category Width Has Been Deleted Succeffully');
    }
}
