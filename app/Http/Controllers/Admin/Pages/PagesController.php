<?php

namespace App\Http\Controllers\Admin\Pages;

use Exception;
use App\Models\Pages;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class PagesController extends Controller
{
    public function __construct()
    {
        $this->page = new Pages;
    }
    public function index()
    {
        $page_list = $this->page->getPagesList();
        return view('admin.pages.view_pages',[
            'page_list'  =>  $page_list
        ]);
    }

    public function storeCustomPage(Request $request)
    {


        try
        {

            if($request->isMethod('post'))
            {
                $form_collect =  $request->input();

                // $request->validate([

                //     'title'             => 'required|min:5|max:255',
                //     'page_body'         =>  'required|min:5',
                //     'slug'              =>  'required'

                // ]);

                $form_collect['meta_tags']  = $request->meta_tags;

                $name                       = $request->file('thumbnail')->getClientOriginalName();

                $form_collect['path']       = $request->file('thumbnail')->store('public');

                $page                       = new Pages;

                $page                       = $page->storeCustomPage($form_collect);

                if(isset($page->id))
                {
                    return redirect()->back();
                    Toastr::success('Custom Page added successfully', 'Success', ["positionClass" => "toast-top-right"]);
                }

            }
            else
            {

                return view('admin.pages.add_page');
            }

        }
        catch(Exception $e)
        {
        }
    }

    public function updateCustomPage(Request $request)
    {
        
        try
        {



            if($request->isMethod('post'))
            {


                $request->validate([

                    'title'             => 'required|min:5|max:255',
                    'page_body'         =>  'required|min:5',
                    'slug'              =>  'required'

                ]);

                $form_collect =  $request->input();
                $name = $request->file('thumbnail')->getClientOriginalName();

                $form_collect['path'] = $request->file('thumbnail')->store('public');

                $form_collect['meta_tags']  = $request->meta_tags;

                $page                   = new Pages;

                $page = $page->updateCustomPage($form_collect);

                if(isset($page->id))
                {
                    return redirect()->back();
                    Toastr::success('Custom Page added successfully', 'Success', ["positionClass" => "toast-top-right"]);
                }

            }
            else
            {
                $id = $request->page_id;

                $page = Pages::find($id);

                if(isset($page->id))
                {
                    return view('admin.pages.update_page',[
                        'page'   => $page
                    ]);
                }

            }

        }
        catch(Exception $e)
        {

        }
    }
}
