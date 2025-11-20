<?php

namespace App\Http\Controllers\Admin\Specification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Rim;
use App\Models\Width;
use App\Models\Ratio;

class RimController extends Controller
{
    // index Method

    public function rim()
    {
        $rim = Rim::with('ratio')->get();
        $width = Width::with('ratio')->get();
        return view('admin.dropdown.rim.index',compact('rim'));
    }


    // Profile For Add

    public function rimAdd()
    {
        // $ratios = Ratio::all();
        $widths = Width::all();
        return view('admin.dropdown.rim.create',get_defined_vars());
    }


    // getting ratio against width

    public function getRatio(Request $request)
    {
        // dd("Hello");
        $width_id = $request->post('widthid');

       $data = Ratio::where('width_id',$width_id)->get();


        $html = '<option value="0">Select Ratio</option>';

        foreach ($data as $list){
            $html.='<option value="'.$list->id.'">'.$list->ratio.'</option>';
        }

        return $html;
    }




    //storing Data

    public function rimAddProcess(Request $request)
    {
        $request->validate([
            'rim' => 'required'
        ]);

        $data = new Rim;
        $data->ratio_id = $request->input('ratio_id');
        $data->width_id = $request->input('width_id');
        $data->rim = $request->input('rim');
        $data->save();
        return redirect('/admin/rim')
            ->with('message','Your Data Has Been Created Successfully');
    }

    // Editing Data

    public function rimedit($id)
    {
        $rim = Rim::findOrFail($id);
        return view('admin.dropdown.rim.edit',compact('ratio'));

    }


    // Updating Data

    public function rimUpdate(Request $request, $id)
    {

        $data = $request->validate([
            'rim' => 'required'
        ]);

        Rim::whereId($id)->update($data);

        return redirect('/admin/rim')
            ->with('message','Your Data Has Been Updated Successfully');
    }


    // Deleting Data

    public function rimdelete($id)
    {
        $data = Rim::findorFail($id);
        $data->delete();
        return redirect('/admin/rim')
            ->with('error','Your Data Has Been Deleted Successfully');

    }
}
