<?php

namespace App\Http\Controllers;

use App\Country;
use App\Models\Activity;
use App\Models\CompanyAssignUser;
use App\Models\Vcard;
use App\State;
use Illuminate\Http\Request;

class ActivityController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $where = [];
        $company = CompanyAssignUser::select('company_id')->where('user_id', auth()->user()->id)->first();
        if(auth()->user()->hasRole('Client')){
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
        }
        $where[] = ['user_id','=',auth()->user()->id];
        $activities = Activity::where($where)->latest()->paginate(10);
       
        return view('activity.index', compact('activities'));
    }

  
}
