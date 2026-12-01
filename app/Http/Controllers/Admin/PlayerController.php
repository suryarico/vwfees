<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Facade\FlareClient\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Page;
use App\Models\Player;
use DB;
use App\Imports\PlayerImport;
use Maatwebsite\Excel\Facades\Excel;
class PlayerController extends Controller
{
    //

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function list()
    {
        $players = Player::all();

        return view('admin.players.index', compact('players'));
    }


    public function add()
    {
        return view('admin.players.add');
    }


    public function create(Request $request)
    {

        $player = Player::Create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'status' => $request->status,
        ]);
        // dd($cat);
        // return response()->json(response());

        $request->session()->flash('success', 'Added Successfully');
        return redirect('/admin/players');
    }



    public function edit($id)
    {
        $players = Player::find($id);
        return view('admin.players.edit', compact('players'));
        // return response()->json($category);
    }
    public function update(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'mobile' => 'required',

        ]);
        $player = Player::find($request->id);
        // $filePath = '';

        $player->name = $request->name;
        $player->mobile = $request->mobile;
        $player->status = $request->status;
        $player->update();


        // return response()->json($category);
        $request->session()->flash('success', 'Updated Successfully');
        return redirect('/admin/players');
    }
    public function delete(Request $request, $id)
    {
        Player::where('id', $id)->delete();
        $request->session()->flash('error', 'Deleted Successfully');
        return redirect('/admin/players');
    }

    public function import(Request $request)
    {
        Excel::import(new PlayerImport, $request->file('select_file'));

        return redirect('admin/players')
            ->with('success', 'Players Imported Successfully');
    }

}
