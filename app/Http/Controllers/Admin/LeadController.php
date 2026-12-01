<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Facade\FlareClient\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\ProductMaster;
use App\Models\Brand;
use App\Models\Series;
use App\Models\Year;
use App\Models\StateMaster;
use App\Models\DistrictMaster;
use App\Models\TahshilMaster;
use App\Models\UserLead;
use App\Models\FreeDoorstep;
use App\Models\HourMaster;
use App\Models\OwnerMaster;
use App\Models\PersonalLoan;
use DB;

class LeadController extends Controller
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

    public function onlineLeads()
    {
        $brand = Brand::all();
        $states = StateMaster::orderBy('name', 'ASC')->get();
        $hours = HourMaster::all();
        $owners = OwnerMaster::orderBy('id', 'ASC')->get();
        $year = Year::orderBy('id', 'desc')->get();

        $leads = UserLead::leftjoin('brands', 'brands.id', '=', 'user_leads.brand_id')
            ->leftjoin('models', 'models.id', '=', 'user_leads.model_id')
            ->leftjoin('year_master', 'year_master.id', '=', 'user_leads.year_id')
            ->leftjoin('states', 'states.id', '=', 'user_leads.state_id')
            ->leftjoin('districts', 'districts.id', '=', 'user_leads.district_id')
            ->leftjoin('tahshil', 'tahshil.id', '=', 'user_leads.tahshil_id')
            ->leftjoin('owners_masters', 'owners_masters.id', '=', 'user_leads.owner_id')
            ->leftjoin('hours_master', 'hours_master.id', '=', 'user_leads.hour_id')
            ->orderBy('id', 'DESC')
            ->where('user_leads.otp_status', 'approved')
            ->get([
                'user_leads.*',
                'brands.title as brand_title',
                'models.title as models_title',
                'year_master.year as year',
                'states.name as state_title',
                'districts.district as district',
                'tahshil.tahshil as tahshil',
                'owners_masters.title as owners_title',
                'hours_master.title as hours_title',
            ]);
        return view('admin.leads.onlineleads', compact('leads', 'brand', 'states', 'hours', 'owners', 'year'));
    }
    public function freedoorstep()
    {
        $states = StateMaster::orderBy('name', 'ASC')->get();
        $freedoorstep = FreeDoorstep::leftjoin('states', 'states.id', '=', 'freedoorsteps.state_id')
            ->leftjoin('districts', 'districts.id', '=', 'freedoorsteps.district_id')
            ->leftjoin('tahshil', 'tahshil.id', '=', 'freedoorsteps.tahshil_id')
            ->orderBy('id', 'DESC')
            ->where('freedoorsteps.otp_verify', 'approved')
            ->get([
                'freedoorsteps.*',
                'states.name as state_title',
                'districts.district as district',
                'tahshil.tahshil as tahshil',

            ]);
        return view('admin.leads.freedoorstep', compact('freedoorstep', 'states'));
    }
    public function getModelbyBrandYear(Request $request)
    {
        $subbrand = DB::table("models")->where("brand_id", $request->brand_id)->get();
        $data = '';
        if ($request->tahshil_id != 0) {
            $data .= " <option value=''> Select Model</option>";
            foreach ($subbrand as $s) {
                if ($request->tahshil_id == $s->id) {
                    $selected = "selected";
                } else {
                    $selected = "";
                }
                $data .= '<option value="' . $s->id . '" ' . $selected . '>' . $s->title . '</option>';
            }
        } else {
            $data .= " <option value=''> Select Model</option>";
            foreach ($subbrand as $s) {
                $data .= "<option value='" . $s->id . "'>" . $s->title . "</option>";
            }
        }
        // dd($data);

        // dd($data);
        return response()->json($data);
    }
    public function leadInsert(Request $request)
    {
        //dd($_POST);
        UserLead::create([
            'username' => $request->customername,
            'brand_id' => $request->brand_id,
            'mobile' => $request->mobile,
            'pan_number' => $request->pan_number,
            'year_id' => $request->year_id,
            'model_id' => $request->model_id,
            'state_id' => $request->state_id,
            'district_id' => $request->district_id,
            'tahshil_id' => $request->tahshil_id,
            'owner_id' => $request->owner_id,
            'hour_id' => $request->hour_id,
            'engine' => $request->engine,
            'tyre' => $request->tyre,
            'otp_status' => "approved",

        ]);
        return redirect('/admin/online-leads');
    }
    public function freedoorstepleadInsert(Request $request)
    {
        //dd($_POST);
        FreeDoorstep::create([
            'fullname' => $request->customername,
            'mobile' => $request->mobile,
            'pan_number' => $request->pan_number,
            'state_id' => $request->state_id,
            'district_id' => $request->district_id,
            'tahshil_id' => $request->tahshil_id,
            'otp_verify' => "approved",


        ]);
        return redirect('/admin/free-door-step');
    }

    public function personalloan()
    {
        $states = StateMaster::orderBy('name', 'ASC')->get();
        $personalloans = PersonalLoan::leftjoin('states', 'states.id', '=', 'personalloans.state_id')
            ->leftjoin('districts', 'districts.id', '=', 'personalloans.district_id')
            ->leftjoin('tahshil', 'tahshil.id', '=', 'personalloans.tahshil_id')
            ->orderBy('id', 'DESC')
            ->where('personalloans.otp_verify', 'approved')
            ->get([
                'personalloans.*',
                'states.name as state_title',
                'districts.district as district',
                'tahshil.tahshil as tahshil',

            ]);
        return view('admin.leads.personalloans', compact('personalloans', 'states'));
    }
}
