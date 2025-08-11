<?php

namespace App\Http\Controllers;

use App\Models\AskQuestion;
use App\Models\Awards;
use App\Models\Card;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\DeliveryStatusLogs;
use App\Models\EmailSentLog;
use App\Models\ProfileGroup;
use App\Models\Setting;
use App\Models\UpdatedAddressLogs;
use App\Models\User;
use DB;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class BackendController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $company_id = $company = $profiles = $card = '';
        $user = auth()->user()->id;
        $cum =  CompanyAssignUser::select('company_id')->where('user_id', $user)->get();
        if(auth()->user()->hasRole('Client'))
            {
            foreach ($cum as $assignment) {
                $company = Company::where('id', $assignment->company_id)->first();
            
                if (!empty($company) && !empty($company->id)) {
                    $company_id = $company->id;
                    break; 
                }
            }
            
            $company = $cum->count();
            $profiles = ProfileGroup::select('id')->where('user_id', $user)->count();
            
            $card = Card::select('id')->where('user_id', $user)->count();
        } elseif(auth()->user()->hasRole('Super Admin')){
            $company = Company::count();
            $profiles = ProfileGroup::count();
            $card = Card::count();
        }
       
        return view('backend.index', compact('company_id','company','profiles','card'));
    }

    // public function create(Request $request){
    //     return view('backend.create');
    // }



    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('backend::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('backend::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
    public function switchGroup(Request $request)
    {
        $groupId = $request->id;
        session(['group_id' => $groupId]);

        return response('success');
    }

    public function select(Request $request)
    {
        $groupId = $request->id;
        session(['group_id' => $groupId]);
        $user = Auth::user();

        ProfileGroup::where('user_id', $user->id)
            ->update(['default' => 0]);
        ProfileGroup::where('id', $groupId)->where('user_id', $user->id)->update([
            'default' => 1,
        ]);
        $val = 1;
        $default = ProfileGroup::select('id')->where('user_id', $user->id)->where('default',$val)->first();

        return response()->json(['default' => $default]);
    }
}
