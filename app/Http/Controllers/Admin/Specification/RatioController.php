<?php

namespace App\Http\Controllers\Admin\Specification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Ratio;
use App\Models\Width;

class RatioController extends Controller
{
    // index Method

    public function ratio()
    {
        $ratios = Ratio::with('width')->get();
        return view('admin.dropdown.ratio.index',compact('ratios'));
    }


    // Profile For Add

    public function ratioAdd()
    {
        $widths = Width::all();
        return view('admin.dropdown.ratio.create',compact('widths'));
    }

    //storing Data

    public function ratioAddProcess(Request $request)
    {
        $request->validate([
            'ratio' => 'required'
        ]);

        $data = new Ratio;
        $data->width_id = $request->width_id;
        $data->ratio = $request->input('ratio');
        $data->save();
        return redirect('/admin/ratio')
            ->with('message','Your Data Has Been Created Successfully');
    }

    // Editing Data

    public function ratioedit($id)
    {
        $ratio = Ratio::findOrFail($id);
        return view('admin.dropdown.ratio.edit',compact('ratio'));

    }


    // Updating Data

    public function ratioUpdate(Request $request, $id)
    {

        $data = $request->validate([
            'ratio' => 'required'
        ]);

        Ratio::whereId($id)->update($data);

        return redirect('/admin/ratio')
            ->with('message','Your Data Has Been Updated Successfully');
    }


    // Deleting Data

    public function ratiodelete($id)
    {
        $data = Ratio::findorFail($id);
        $data->delete();
        return redirect('/admin/ratio')
            ->with('error','Your Data Has Been Deleted Successfully');

    }
}
