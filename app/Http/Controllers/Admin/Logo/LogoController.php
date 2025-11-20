<?php

namespace App\Http\Controllers\Admin\Logo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Logo;

class LogoController extends Controller
{
    /**  logo List FUnction **/

    public function logoList()
    {
        $logos = Logo::all();
        return view('admin.logo.index',get_defined_vars());
    }

    /**  Add Logo Form **/

    public function addLogo()
    {
        return view('admin.logo.create');
    }

    /**  Storing Logo Into DataBase **/

    public function store(Request $request)
    {
        $request->validate([
            'logo_img' => 'required',
            'area' => 'required'
        ]);

        Logo::create([
            'is_published' => $request->input('area'),
            'logo_img' => $request->hasFile('logo_img') ? $request->file('logo_img')->store('Logo', 'public')  : ''
        ]);

        return redirect('/admin/lago-list')->with('success','Your Logo Has Been Added SuccessFully');

    }



    /**  Delete logo  **/


    public function deletLogo($id)
    {
        $data = Logo::where('id',$id)->first();
        $data->delete();

        return back()->with('error','Your Logo Has Been Deleted Successfully');

    }
}
