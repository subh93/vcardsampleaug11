<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;


class RegistrationController extends Controller
{
    use RegistersUsers;


    protected $redirectTo = '/backend/dashboard';


    public function __construct()
    {
        $this->middleware('guest');
    }

    public function emailotp(Request $request) {
        
       dd("hhh");   
      
    }
}
