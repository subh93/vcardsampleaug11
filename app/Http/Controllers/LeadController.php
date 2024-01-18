<?php

namespace App\Http\Controllers;

use App\Models\CompanyAssignUser;
use App\Models\ProfileGroup;
use App\Models\Vcard;
use Illuminate\Http\Request;

class LeadController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $where = [];
        if (!empty($request['name'])) {
            $where[] = ['profile_name', 'like', '%' . $request['name'] . '%'];
        }
        $company = CompanyAssignUser::select('company_id')->where('user_id', auth()->user()->id)->first();
        if(auth()->user()->hasRole('Super Admin')){
            $leads = Vcard::where($where)->paginate(10);
        }else{
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
        $where[] = ['user_id','=',auth()->user()->id];
        // $where[] = ['company_id','=',$company];
        }
        $leads = Vcard::where($where)->paginate(10);
       
        return view('lead.index', compact('leads'));
    }
}
