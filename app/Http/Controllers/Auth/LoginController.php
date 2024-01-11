<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\ProfileGroup;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/backend/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function validateLogin(Request $request)
    {
        $this->validate($request, [
            $this->username() => 'required',
            'password' => 'required',
            //            'g-recaptcha-response' => 'required|recaptcha'
        ]);
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
           
            if (auth()->check()) {
                $user = auth()->user();
                $val = 1;
                $companyId = ProfileGroup::select('id', 'profile_name')->where('user_id', $user->id)->where('status', $val)->first();

                if ($companyId) {
                    $group_id = $companyId->id;
                    $group_name = $companyId->name;
                    session(['group_id' => $group_id, 'group_name' => $group_name]);
                }

                return redirect('/backend/dashboard');
            }
        }

        return redirect("login")->withSuccess('Oppes! You have entered invalid credentials');
    }
}
