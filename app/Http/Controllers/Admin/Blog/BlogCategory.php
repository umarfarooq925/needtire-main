<?php

namespace App\Http\Controllers\Admin\Blog;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\BlogCategories;
use App\Http\Controllers\Controller;

class BlogCategory extends Controller
{
    /**  Blog Category List Function **/
    public function index()
    {
        $categories = BlogCategories::all();
        return view('admin.blog.blogCategory.index',get_defined_vars());
    }


    /**  Blog Category Create Form Function  **/

    public function create()
    {
        return view('admin.blog.blogCategory.create');
    }


    /** Blog Category Function To Store Data **/

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
        ]);

        $data = new BlogCategories;
        $data->category_name = $request->input('category_name');
        $data->category_image = $request->hasFile('category_image') ? $request->file('category_image')->store('Blog', 'public')  : '';
        $data->slug = Str::slug($request->category_name);
        $arr = $request->input('meta_keywords');
        $data->meta_keywords = implode(",",$arr);
        $data->meta_description = $request->input('meta_description');
        $data->save();
        return redirect('admin/blog-category')->with('success','Blog Category Has Been Added Successfully');
    }


    /** Blog Category Edit Function **/
    public function edit($slug)
    {
        $category = BlogCategories::where('slug',$slug)->first();
        return view('admin.blog.blogCategory.edit',get_defined_vars());
    }


    /** Update the Category of blogs **/

    public function update(Request $request, $slug)
    {
        $data = BlogCategories::where('slug',$slug)->first();
        $data->category_name = $request->input('category_name');
        if($request->hasFile('category_image')){
            $data->category_image = $request->hasFile('category_image') ? $request->file('category_image')->store('Blog', 'public')  : '';
        }
        else{
            unset($data['category_image']);
        }
        $data->slug = Str::slug($request->category_name);
        $arr = $request->input('meta_keywords');
        $data->meta_keywords = implode(",",$arr);;
        $data->meta_description = $request->input('meta_description');
        $data->update();
        return redirect('admin/blog-category')->with('success','Blog Category has Been Updated');
    }



    /**  Active and Deactive function of Blog Category  **/

    public function delete($slug)
    {
        $data = BlogCategories::where('slug',$slug)->first();
        if($data->status == 1){
            $data->status = 0;
        }
        else{
            $data->status = 1;
        }

        $data->update();
        return back()->with('error','Broker Category Status has Been Changed Successfully');
    }
}
