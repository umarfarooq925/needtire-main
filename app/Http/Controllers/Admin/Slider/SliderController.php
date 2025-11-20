<?php

namespace App\Http\Controllers\Admin\Slider;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    // Slider List Function

    public function index()
    {
        $slider = Slider::all();
        return view('admin.slider.index',get_defined_vars());
    }

    // Slider Create FUnction

    public function create()
    {
        return view('admin.slider.create');
    }

    // Store function of slider
    public function store(Request $request)
    {
        $request->validate([
            'slider_image' => 'required',
            'badge_title' => 'required',
            'heading' => 'required',
            'paragraph' => 'required',
        ]);

        $data = new Slider;
        $data->slider_image = $request->hasFile('slider_image') ? $request->file('slider_image')->store('coupan', 'public')  : '';
        $data->badge_title = $request->input('badge_title');
        $data->heading = $request->input('heading');
        $data->paragraph = $request->input('paragraph');

        $data->save();

        return redirect('admin/slider')->with('success','Slider Has Been Added Successfully');

    }


    // Delete Function of Slider

    public function delete($id)
    {
        $data = Slider::where('id',$id)->first();
        $data->delete();
        return back()->with('error','Slider Has Been Deleted Successfully');
    }
}
