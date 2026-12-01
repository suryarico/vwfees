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
use App\Models\PersonalLoan;
use App\Models\UserLead;
use App\Models\FreeDoorstep;
use DB;
use App\Models\Player;
use App\Models\MatchPlayerFee;
use App\Models\MatchData;

class UserController extends Controller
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


    public function home()
    {
        $users = User::all();
        $totalPlayers = Player::count();

        $totalMatches = MatchData::count();

        $totalCollection = MatchPlayerFee::sum('paid_fee');

        $totalPending = MatchPlayerFee::sum('pending_fee');

        $totalCompleted = MatchPlayerFee::where(
            'payment_status',
            'Completed'
        )->count();

        $totalPartial = MatchPlayerFee::where(
            'payment_status',
            'Partial'
        )->count();

        $totalPendingPlayers = MatchPlayerFee::where(
            'payment_status',
            'Pending'
        )->count();
        return view('admin.dashboard', compact('users', 'totalPlayers', 'totalCollection', 'totalPending', 'totalCompleted', 'totalMatches', 'totalPartial', 'totalPendingPlayers'));
        // return view('admin.dashboard', compact('user'));
    }


    public function list()
    {
        $user = User::leftjoin('category', 'users.category_id', '=', 'category.id')
            ->leftjoin('subcategory', 'users.subcategory_id', '=', 'subcategory.id')
            ->get(['users.*', 'category.category', 'subcategory.subcategory']);
        return view('admin.users.usermanagement', compact('user'));
    }

    public function add(request $id)
    {

        $type = Auth::user()->role;

        if ($type == 'agent') {
            session()->flash('error', 'You are not authorise for this operation', );
            return redirect('/agent');
        }
        $where = array('id' => Auth::user()->id);
        $users = User::where($where)->first();
        $category = Category::all();
        $subcategory = Subcategory::all();
        return view('admin.users.add', compact('users', 'category', 'subcategory'));
    }

    public function create(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required',
            'role' => 'required',
            // 'category' => 'required',
            // 'subcategory' => 'required',
            'password' => 'required',
            'status' => 'required',
        ]);

        User::Create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            // 'category_id' => $request->category,
            // 'subcategory_id' => $request->subcategory,
            'password' => Hash::make($request->password),
            'status' => $request->status,
        ]);
        $request->session()->flash('success', 'User Added Successfully');
        return redirect('/admin/user');
    }

    public function edit($id)
    {
        $where = array('id' => $id);
        $users = User::where($where)->first();
        $category = Category::all();
        $subcategory = Subcategory::where('category_id', Auth::user()->category_id)->get();
        ;
        return view('admin.users.edit')->with(compact('users', 'category', 'subcategory'));
    }
    public function update(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required',
            'role' => 'required',
            // 'category' => 'required',
            // 'subcategory' => 'required',
            'status' => 'required',
            // 'password' => 'required',
        ]);
        if ($request->password) {
            User::where('id', $request->id)->update([
                'name' => $request->name,
                'email' => $request->email,
                // 'category_id' => $request->category,
                // // 'process_id' => $request->process_id,
                // 'subcategory_id' => $request->subcategory,
                'role' => $request->role,
                'status' => $request->status,
                'password' => Hash::make($request->password),
            ]);
            $request->session()->flash('success', 'User Updated Successfully');
            return redirect('/admin/user');
        } else {
            User::where('id', $request->id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'status' => $request->status,
                // 'category_id' => $request->category,
                // 'subcategory_id' => $request->subcategory,
            ]);
            $request->session()->flash('success', 'User Updated Successfully');
            return redirect('/admin/user');
        }
    }
    public function delete(Request $request, $id)
    {
        User::where('id', $id)->delete();
        $request->session()->flash('error', 'User Deleted Successfully');
        return redirect('/admin/user');
    }
}
