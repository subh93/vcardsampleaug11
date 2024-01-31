<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Http\Controllers\Controller;
use App\Models\ProfileGroup;
use App\Models\Role;
use App\Models\Template;
use App\Models\User;
use App\Models\UserTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class RegistrationController extends Controller
{


    public function sendOtp(Request $request)
    {
        // $apiHost = 'https://profilemgmt.nowtestme.com/public/api/';

        $mobileNo = '';
        $ccode = '';
        $email = '';

        if (!empty($request->phone)) {
            $mobileNo = $request->phone;
            $ccode = $request->ccode;
            // $apiUrl = $apiHost . 'register/mobile-otp';
            // $headers = [
            //     'x-loco-app-ver' => '3',
            //     'x-loco-api-ver' => '3',
            //     'x-loco-ip' => '3',
            //     'x-loco-ua' => 'audio/L24',
            //     'x-loco-info' => 'wqwer',
            //     'accept' => 'application/json'
            // ];
            $api = 'register/mobile-otp';
            $data = [
                'mobile' => $mobileNo,
                'ccode' => $ccode,
            ];
            $baseurl = config('project.url.register');
            $apiUrl = $baseurl . $api;
            $method = 'get';
            $response = Common::apiCall($apiUrl, $method, $data);
            // $response = Http::withHeaders($headers)->get($apiUrl, [
            //     'mobile' => $mobileNo,
            //     'ccode' => $ccode,
            // ]);

            return response()->json($response->json());
        } elseif (!empty($request->email)) {
            $email = $request->email;
            // $apiUrl = $apiHost . 'register/email-otp';

            // $response = Http::get($apiUrl, [
            //     'email' => $email,
            // ]);

            $api = 'register/email-otp';
            $data = [
                'email' => $email,
            ];
            $baseurl = config('project.url.register');
            $apiUrl = $baseurl . $api;
            $method = 'get';
            $response = Common::apiCall($apiUrl, $method, $data);
            return response()->json($response->json());
        }
    }

    public function otpVerify(Request $request)
    {
        // $apiHost = 'https://profilemgmt.nowtestme.com/public/api/';
        $email = '';
        $mobileNo = '';
        $ccode = '';
        $otp = '';

        if (!empty($request->phone)) {

            $name = $request->name;
            $mobileNo = $request->phone;
            $ccode = $request->ccode;
            $otp = $request->otp;
            // $apiUrl = $apiHost . 'register/mobile-otp-verify';
            // $headers = [
            //     'x-loco-app-ver' => '3',
            //     'x-loco-api-ver' => '3',
            //     'x-loco-ip' => '3',
            //     'x-loco-ua' => 'audio/L24',
            //     'x-loco-info' => 'wqwer',
            //     'accept' => 'application/json'
            // ];

            // $response = Http::withHeaders($headers)->post($apiUrl, [
            //     'mobile' => $mobileNo,
            //     'ccode' => $ccode,
            //     'otp' => $otp,
            // ]);
            // $res = $response->json();

            $api = 'register/mobile-otp-verify';
            $data = [
                'mobile' => $mobileNo,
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
                        $role = Role::where('name', 'Client')->first();
                        UserTranslation::create([
                            'user_id' => $user->id,
                            'name' => $name,
                            'slug'     => Common::slugify($name),
                        ]);
                        $user->assignRole($role->id);
                        $val = 1;
                        $group = ProfileGroup::create([
                            'profile_name' => 'Default',
                            'user_id' => $user->id,
                            'default_profile' => $val,
                            'status' => $val,
                            'profile_slug' => $user->slug,
                        ]);
                        $temp = Template::create([
                            'user_id' => $user->id,
                            'profile_id' => $group->id,
                            'template' => 'basic',
                        ]);
                        ProfileGroup::where('id', $group->id)->update([
                            'temp_id' => $temp->id,
                        ]);
                        return response()->json(['type' => 'success', 'msg' => 'Login successful']);
                        // return response()->json(['msg' => 'Login successful']);
                    }

                    return response()->json($response->json());
                }
            } else {

                return response()->json($response->json());
            }
        } elseif (!empty($request->email)) {

            $name = $request->name;
            $email = $request->email;
            $otp = $request->otp;
            // $apiUrl = $apiHost . 'register/email-otp-verify';

            // $response = Http::post($apiUrl, [
            //     'email' => $email,
            //     'otp' => $otp,
            // ]);
            // $res = $response->json();


            $api = 'register/email-otp-verify';
            $data = [
                'mobile' => $mobileNo,
                'email' => $email,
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
                        $role = Role::where('name', 'Client')->first();
                        UserTranslation::create([
                            'user_id' => $user->id,
                            'name' => $name,
                            'slug'     => Common::slugify($name),
                        ]);
                        $user->assignRole($role->id);
                        $val = 1;
                        $group = ProfileGroup::create([
                            'profile_name' => 'Default',
                            'user_id' => $user->id,
                            'default_profile' => $val,
                            'status' => $val,
                            'profile_slug' => $user->slug,
                        ]);
                        $temp = Template::create([
                            'user_id' => $user->id,
                            'profile_id' => $group->id,
                            'template' => 'basic',
                        ]);
                        ProfileGroup::where('id', $group->id)->update([
                            'temp_id' => $temp->id,
                        ]);
                        return response()->json(['type' => 'success', 'msg' => 'Login successful']);
                        // return response()->json(['msg' => 'Login successful']);
                    }

                    return response()->json($response->json());
                }
            } else {
                return response()->json($response->json());
            }
        }
    }
}
