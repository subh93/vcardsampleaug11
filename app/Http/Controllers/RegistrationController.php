<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RegistrationController extends Controller
{

    var $apiHost = 'https://profilemgmt.nowtestme.com/public/api/';

    public function emailOtp(Request $request)
    {

        $mobileNo = '';
        $ccode = '';
        $all = $request->all();
        
        if (!empty($all['phone'])) {
            $mobileNo  = $all['phone'];
            $ccode = $all['ccode'];  
        } 

        echo $apiUrl = $this->apiHost.'register/mobile-otp?mobile='.$mobileNo.'&ccode=+'.$ccode;

        echo "<pre>====";
        print($this->getApi($apiUrl));
        exit;

        $response = Http::get($apiUrl, [
            'mobile' => $mobileNo,
            'ccode' => $ccode,
        ]);   

        echo $apiUrl; exit;
        echo "<pre>====";
        echo $apiUrl;
        //print_r($response);
        exit;
        // elseif (!empty($request->email)) {
        //     $apiUrl = url('api/register/email-otp');
        //     $email = $request->email;
            
        //     $response = Http::get($apiUrl, [
        //         'email' => $email,
        //     ]);
          
        // }

        
        dd($response->getBody()->getContents());
    }



    function getApi($url) {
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
