<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**  Category Lists **/

    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index',get_defined_vars());
    }

    /**  Add New Category form **/

    public function create()
    {
        return view('admin.category.create');
    }

    /**  Category Store **/

    public function store(Request $request)
    {
        // Check Category Name Exists Or Not
        $checkCategory = Category::where('category',$request->input('category'))->first();

        if($checkCategory){
            return back()->with('error','Category Name Already Exists');
        }
        else{
            $data = new Category;
            $data->category = $request->input('category');
            $data->image = $request->hasFile('image') ? $request->file('image')->store('Category', 'public')  : '';
            $data->save();
            return redirect('/admin/category')->with('success','Your Category Has Been Created Successfully');
        }


    }

    /**  Edit Category  **/
    public function edit($id)
    {
        $data = Category::where('id',$id)->first();
        // return $data;
        return view('admin.category.edit',get_defined_vars());

    }

    /**  Update Category **/

    // public function update(Request $request, $id)
    // {
    //     $data =
    // }


    public function delete($id)
    {
        $data = Category::where('id',$id);
        $data->delete();
        return back()->with('error','Category Has Been Deleted Successfully');
    }
}
