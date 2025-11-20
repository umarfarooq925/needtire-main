<?php

namespace App\Http\Controllers\Admin\Feature;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Feature;

class FeatureController extends Controller
{
    /** Calling Feature List View  function**/

    public function featureList()
    {
        $features = Feature::all();
        return view('admin.feature.index',get_defined_vars());
    }

    /**  Calling Adding Feature Function **/

    public function addfeature()
    {
        return view('admin.feature.create');
    }


    /**  Storing featurer Into Database Function  **/

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required',
            'title' => 'required',
            'description' => 'required',
        ]);

        $data = new Feature;
        $data->image = $request->hasFile('image') ? $request->file('image')->store('Feature', 'public')  : '';
        $data->title = $request->input('title');
        $data->description = $request->input('description');

        $data->save();
        return redirect('admin/feature-list')->with('success','Your Feature Detail has Been Added successfully');
    }


    /** Delete Feature **/

    public function deletFeature($id)
    {
        $data = Feature::where('id',$id)->first();
        $data->delete();
        return back()->with('error','Your Feature Details Has Been Deleted Successfully');
    }
}
