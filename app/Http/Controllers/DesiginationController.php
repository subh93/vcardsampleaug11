<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DesiginationController extends Controller
{
    public function create(Request $request)
    {
        dd($request->all());
        $user = Auth::user()->id;
        $validate = $request->validate([
            'designation' => 'nullable|string'
        ]);

    }
}