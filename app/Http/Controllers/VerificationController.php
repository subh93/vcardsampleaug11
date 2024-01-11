<?php

namespace App\Http\Controllers;

use Session;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VerificationController extends Controller
{
    public function index($enc_id){
        $id = decrypt($enc_id);
        $employee = User::select('id')->where('id',$id)->where('status',2)->first();
        if(empty($employee)){
            abort(404);
        }
        return view('verification.index', compact('enc_id') );
    }

    public function verifySapid($enc_id,Request $request){
        $sap_verified = false;
        $id = decrypt($enc_id);
        $request->validate([
            'sap_id' => 'required|min:3|max:20'
        ], [
            'sap_id.required' => 'SAP ID is required'
        ]);
        $employee = User::select('sap_id')->where('id',$id)->where('status',2)->first();
        if(empty($employee)){
            abort(404);
        }
        if(!empty($employee->sap_id) && $employee->sap_id == $request->sap_id){
            $sap_verified = true;
            Session::put('sap_verified', $sap_verified);
        } else {
            return redirect()->back()->with('error','SAP ID not matched with our records.');
        }
        return view('verification.index', compact('enc_id') );
    }

    public function setPassword($enc_id, Request $request)
    {
        $id = decrypt($enc_id);
        $employee = User::select('id')->where('id',$id)->where('status',2)->first();
        if(empty($employee)){
            abort(404);
        }
        if(empty(Session::get('sap_verified'))){
            return redirect()->route('verify.sapid');
        }
        $request->validate([
          'new_password' => ['required','min:6'],
          'password_confirmation' => ['same:new_password'],
        ]);
        User::find($employee->id)->update(['password'=> Hash::make($request->new_password),'status'=>1,'password_reset_by_sapid'=>'1']);
        Session::put('sap_verified',false);
        return redirect()->route('login')->with('success','Password set successfully, Please login.');
    }
}
