<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class RegistrationController extends Controller
{


    public function sendOtp(Request $request)
    {
        $apiHost = 'https://profilemgmt.nowtestme.com/public/api/';

        $mobileNo = '';
        $ccode = '';
        $email = '';

        if (!empty($request->phone)) {
            $mobileNo = $request->phone;
            $ccode = $request->ccode;
            $apiUrl = $apiHost . 'register/mobile-otp';
            $headers = [
                'x-loco-app-ver' => '3',
                'x-loco-api-ver' => '3',
                'x-loco-ip' => '3',
                'x-loco-ua' => 'audio/L24',
                'x-loco-info' => 'wqwer',
                'accept' => 'application/json'
            ];
            $response = Http::withHeaders($headers)->get($apiUrl, [
                'mobile' => $mobileNo,
                'ccode' => $ccode,
            ]);

            return response()->json($response->json());
        } elseif (!empty($request->email)) {
            $email = $request->email;
            $apiUrl = $apiHost . 'register/email-otp';

            $response = Http::get($apiUrl, [
                'email' => $email,
            ]);

            return response()->json($response->json());
        }
    }

    public function otpVerify(Request $request)
    {
        $apiHost = 'https://profilemgmt.nowtestme.com/public/api/';

        $email = '';
        $mobileNo = '';
        $ccode = '';
        $otp = '';

        if (!empty($request->phone)) {

            $mobileNo = $request->phone;
            $ccode = $request->ccode;
            $otp = $request->otp;
            $apiUrl = $apiHost . 'register/mobile-otp-verify';
            $headers = [
                'x-loco-app-ver' => '3',
                'x-loco-api-ver' => '3',
                'x-loco-ip' => '3',
                'x-loco-ua' => 'audio/L24',
                'x-loco-info' => 'wqwer',
                'accept' => 'application/json'
            ];

            $response = Http::withHeaders($headers)->post($apiUrl, [
                'mobile' => $mobileNo,
                'ccode' => $ccode,
                'otp' => $otp,
            ]);
            $res = $response->json();
            $tokenId = $res['data']['token']['tokenable_id'];
            if ($tokenId) {
                $user = User::select('id')->where('id', $tokenId)->first();
                if (!empty($user)) {
                    Auth::loginUsingId($user->id);
                    return response()->json(['type' => 'success', 'msg' => 'Login successful']);
                    // return response()->json(['msg' => 'Login successful']);
                }

                return response()->json($response->json());
            }
        } elseif (!empty($request->email)) {

            $email = $request->email;
            $otp = $request->otp;
            $apiUrl = $apiHost . 'register/email-otp-verify';

            $response = Http::post($apiUrl, [
                'email' => $email,
                'otp' => $otp,
            ]);
            $res = $response->json();
            
            $tokenId = $res['data']['token']['tokenable_id'];
           
            if ($tokenId) {
                $user = User::select('id')->where('id', $tokenId)->first();
        
                if (!empty($user)) {
                    Auth::loginUsingId($user->id);
                    return response()->json(['type' => 'success', 'msg' => 'Login successful']);
                    // return response()->json(['msg' => 'Login successful']);
                }

                return response()->json($response->json());
            }
        }
    }
}
