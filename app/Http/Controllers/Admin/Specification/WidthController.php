<?php

namespace App\Http\Controllers\Admin\Specification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Width;

class WidthController extends Controller
{
    // index Method

    public function width()
    {
        $widths = Width::all();
        return view('admin.dropdown.width.index',compact('widths'));
    }


    // Profile For Add

    public function widthAdd()
    {
        return view('admin.dropdown.width.create');
    }

    //storing Data

    public function widthAddProcess(Request $request)
    {
        $request->validate([
            'width' => 'required'
        ]);

        $data = new Width;
        $data->width = $request->input('width');
        $data->save();
        return redirect('/admin/width')
            ->with('message','Your Data Has Been Created Successfully');
    }

    // Editing Data

    public function widthedit($id)
    {
        $width = Width::findOrFail($id);
        return view('admin.dropdown.width.edit',compact('width'));

    }


    // Updating Data

    public function widthUpdate(Request $request, $id)
    {

        $data = $request->validate([
            'width' => 'required'
        ]);

        Width::whereId($id)->update($data);

        return redirect('/admin/width')
            ->with('message','Your Data Has Been Updated Successfully');
    }


    // Deleting Data

    public function widthdelete($id)
    {
        $data = Width::findorFail($id);
        $data->delete();
        return redirect('/admin/width')
            ->with('error','Your Data Has Been Deleted Successfully');

    }
}

