<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\BlogCategories;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    /**  Blog List Function **/

    public function index()
    {
        $blog = Blog::all();
        return view('admin.blog.index',get_defined_vars());
    }


    /** blog create function   **/

    public function create()
    {
        $category = BlogCategories::where('status',1)->get();
        return view('admin.blog.create',get_defined_vars());
    }

    /** Blog Post Store Function  **/

    public function store(Request $request)
    {
        $request->validate([
            'blog_category_id' => 'required',
            'title' => 'required',
            'thumbnail' => 'required',
            'body' => 'required',
        ]);

        $checkPost = Blog::where('title',$request->input('title'))->first();

        if($checkPost)
        {
            return back()->with('error','Blog Post Already Exists');
        }
        else{
            $data = new Blog;
            $data->blog_category_id = $request->input('blog_category_id');
            $data->title = $request->input('title');
            $data->thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail')->store('Blog', 'public')  : '';
            $data->slug = Str::slug($request->title);
            $arr = $request->input('meta_keywords');
            $data->meta_keywords = implode(",",$arr);;
            $data->meta_description = $request->input('meta_description');
            $data->body = $request->input('body');
            $data->save();
            return redirect('admin/blog')->with('success','Blog Post Created suceessfully');
        }
    }



    /** Edit Form of Blog Post FUnction **/

    public function edit($slug)
    {
        $blog = Blog::where('slug',$slug)->first();
        $category = BlogCategories::where('status',1)->get();
        return view('admin.blog.edit',get_defined_vars());
    }


    /**  Update the Blog Post Function **/
    public function update(Request $request, $slug)
    {
        $data = Blog::where('slug',$slug)->first();
        $data->blog_category_id = $request->input('blog_category_id');
        $data->title = $request->input('title');
        if($request->hasFile('thumbnail')){
            $data->thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail')->store('Blog', 'public')  : '';
        }
        else{
            unset($data['thumbnail']);
        }
        $data->slug = Str::slug($request->title);
        $arr = $request->input('meta_keywords');
        $data->meta_keywords = implode(",",$arr);;
        $data->meta_description = $request->input('meta_description');
        $data->body = $request->input('body');

        $data->update();
        return redirect('admin/blog')->with('success','Blog Post Has Been Updated Successfully');
    }


    /**  Blog Post Active And Deactive Function **/

    public function delete($slug)
    {
        $data = Blog::where('slug',$slug)->first();
        if($data->status == 1){
            $data->status = 0;
        }
        else{
            $data->status = 1;
        }

        $data->update();
        return back()->with('error','Blog Post Status has Been Changed Successfully');
    }

}
