<?php

namespace App\Http\Controllers\Admin\FAQ;

use App\Models\FAQ;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FAQController extends Controller
{
    /**  FAQ List Function **/

    public function index()
    {
        $faq = FAQ::all();
        return view('admin.faq.index',get_defined_vars());
    }


    /**  FAQ form Fnction **/

    public function create()
    {
        return view('admin.faq.create');
    }


    /** FAQ Store Function **/

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);


        $checkFaq = FAQ::where('title',$request->input('title'))->first();

        if($checkFaq)
        {
            return back()->with('error','FAQ Already Exists');
        }
        else
        {
            $data = new FAQ;
            $data->title = $request->input('title');
            $data->description = $request->input('description');
            $data->slug = Str::slug($request->title);
            $data->save();

            return redirect('/admin/faq')->with('success','Your Data Has Been Created Successfully');
        }
    }



    /**  Edit Form Function of FAQ  **/

    public function edit($slug)
    {
        $data = FAQ::where('slug',$slug)->first();
        return view('admin.faq.edit',get_defined_vars());
    }

    /** Update function of FAQ **/

    public function update(Request $request, $slug)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $data = FAQ::where('slug',$slug)->first();
        $data->title = $request->input('title');
        $data->description = $request->input('description');
        $data->slug = Str::slug($request->title);

        $data->update();
        return redirect('/admin/faq')->with('success','Your Data Has Been Updated Successfully');

    }


    /**  FAQ Active And Deactive Function **/

    public function delete($slug)
    {
        $data = FAQ::where('slug',$slug)->first();
        if($data->status == 1){
            $data->status = 0;
        }
        else{
            $data->status = 1;
        }

        $data->update();
        return back()->with('error','FAQ Status has Been Changed Successfully');
    }
}
