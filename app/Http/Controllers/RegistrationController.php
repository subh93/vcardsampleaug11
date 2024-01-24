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
            if ($res) {
                $user = User::select('id')->where('phone_number', $mobileNo)->first();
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
            // $res = $response->json();
            $responseBody = $response->getBody()->getContents();
            dd($responseBody);
            $res = "";
            $token = $res['data']['token'];
           
            if ($res) {
                $user = User::select('id')->where('remember_token', $token)->first();
                dd( $user);
                if (!empty($user)) {
                    Auth::loginUsingId($user->id);
                    return response()->json(['type' => 'success', 'msg' => 'Login successful']);
                    // return response()->json(['msg' => 'Login successful']);
                }

                return response()->json($response->json());
            }
        }
    }

    public function mobileOtp(Request $request)
    {

        $apiHost = 'https://profilemgmt.nowtestme.com/public/api/';
        $mobileNo = '';
        $ccode = '';
        $all = $request->all();
        dd($all);
    }


    function getApi($url)
    {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "X-Custom-Header: header-value",
            "Content-Type: application/json"
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_HEADER, true);
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }
}
