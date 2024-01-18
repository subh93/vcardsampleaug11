<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RegistrationController extends Controller
{


    public function emailOtp(Request $request)
    {
        if (!empty($request->phone)) {
            $apiUrl = url('api/register/mobile-otp');
            $mobileNumber = $request->phone;
            $countryCode = $request->ccode;

            $response = Http::get($apiUrl, [
                'mobile' => $mobileNumber,
                'ccode' => $countryCode,
            ]);
        } elseif (!empty($request->email)) {
            $apiUrl = url('api/register/email-otp');
            $email = $request->email;
            
            $response = Http::get($apiUrl, [
                'email' => $email,
            ]);
            dd($response);
        }

        
        dd($response->getBody()->getContents());
    }
}
