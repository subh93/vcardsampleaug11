<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Common;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\ProfileGroup;
use App\Models\User;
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
            'g-recaptcha-response' => 'required|recaptcha'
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

    public function index()
    {
        return view('auth.otplogin');
    }

    public function loginOtp(Request $request)
    {
        $email = '';
        $phone = '';

        if (!empty($request->email)) {
            $email = $request->email;
            $api = 'register/login-using-otp';
            $data = [
                'username' => $email,
            ];
            $baseurl = config('project.url.register');
            $apiUrl = $baseurl . $api;
            $method = 'post';
            $response = Common::apiCall($apiUrl, $method, $data);

            return response()->json($response->json());
        } elseif (!empty($request->phone)) {

            $phone = $request->phone;
            $ccode = $request->ccode;
            $api = 'register/login-using-otp';
            $data = [
                'username' => $phone,
                'ccode' => $ccode,
            ];
            $baseurl = config('project.url.register');
            $apiUrl = $baseurl . $api;
            $method = 'post';
            $response = Common::apiCall($apiUrl, $method, $data);

            return response()->json($response->json());
        }
    }
    public function verifyOtp(Request $request)
    {

        $email = '';
        $phone = '';
        $otp = '';
        if (!empty($request->email)) {
            $email = $request->email;
            $otp = $request->otp;
            $api = 'register/login-using-otp-verify';
            $data = [
                'username' => $email,
                'otp' => $otp,
            ];
            $baseurl = config('project.url.register');
            $apiUrl = $baseurl . $api;
            $method = 'post';
            $response = Common::apiCall($apiUrl, $method, $data);
            $res = $response->json();
            if ($response->status() == 200) {
                $tokenId = $res['data']['token']['tokenable_id'];

                if ($tokenId) {
                    $user = User::select('id')->where('id', $tokenId)->first();
                    if (!empty($user)) {
                        Auth::loginUsingId($user->id);

                        return response()->json(['type' => 'success', 'msg' => 'Login successful']);
                    }
                    return response()->json($response->json());
                }
            }

            return response()->json($response->json());
        } elseif ($request->phone) {
            $phone = $request->phone;
            $ccode = $request->ccode;
            $otp = $request->otp;
            $api = 'register/login-using-otp-verify';
            $data = [
                'username' => $phone,
                'ccode' => $ccode,
                'otp' => $otp,
            ];
            $baseurl = config('project.url.register');
            $apiUrl = $baseurl . $api;
            $method = 'post';
            $response = Common::apiCall($apiUrl, $method, $data);

            $res = $response->json();
            if ($response->status() == 200) {
                $tokenId = $res['data']['token']['tokenable_id'];

                if ($tokenId) {
                    $user = User::select('id')->where('id', $tokenId)->first();
                    if (!empty($user)) {
                        Auth::loginUsingId($user->id);

                        return response()->json(['type' => 'success', 'msg' => 'Login successful']);
                    }
                    return response()->json($response->json());
                }
            }

            return response()->json($response->json());
        }
    }
}
