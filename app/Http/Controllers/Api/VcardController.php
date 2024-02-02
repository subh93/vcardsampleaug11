<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Client;
use App\Models\Company;
use App\Models\Desigination;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\Home;
use App\Models\Menu;
use App\Models\ProfileGroup;
use App\Models\Setting;
use App\Models\Vcard;
use Illuminate\Http\Request;

class VcardController extends Controller
{

    public $successStatus                   = 200;
    public $failStatus                      = 400;
    public $response                        = ['msg' => '', 'msg_type' => 'success', 'data' => [], 'error' => ''];

    public function gallery(Request $request)
    {
        $user_id = $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "profile Id Is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $gallery = Gallery::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->get();
        if (!empty($gallery) && count($gallery) > 0) {

        $this->response['msg']          = 'Successfully Get Images';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $gallery;

        return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Images Not Found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $gallery;

        return response()->json($this->response, $this->successStatus);
    }

    public function home(Request $request)
    {
        $user_id = $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "profile Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $home = Home::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->first();
        if (!empty($home)) {

            $this->response['msg']          = 'Successfully Get Data';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $home;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Data Not Found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $home;

        return response()->json($this->response, $this->successStatus);
    }

    public function client(Request $request)
    {
        $user_id = '';
        $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "Profile Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $client = Client::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->get();
        if (!empty($client) && count($client) > 0) {

            $this->response['msg']          = 'Successfully Get Client';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $client;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Client Not Found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $client;

        return response()->json($this->response, $this->successStatus);
    }

    public function document(Request $request)
    {
        $user_id = '';
        $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "Profile Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $document = Document::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->first();
        if (!empty($document) && count($document) > 0) {

            $this->response['msg']          = 'Successfully Get Document';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $document;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Document Not Found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $document;

        return response()->json($this->response, $this->successStatus);
    }

    public function about(Request $request)
    {
        $user_id = '';
        $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id  is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "Profile Id  is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $about = About::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->first();
        if (!empty($about)) {

            $this->response['msg']          = 'Successfully Get Data';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $about;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Data not found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $about;

        return response()->json($this->response, $this->successStatus);
    }

    public function setting(Request $request)
    {
        $user_id = '';
        $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "Profile Id  is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $setting = Setting::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->first();
        if (!empty($setting)) {

            $this->response['msg']          = 'Successfully Get Data';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $setting;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Data Not Found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $setting;

        return response()->json($this->response, $this->successStatus);
    }

    public function desigination(Request $request)
    {
        $user_id = '';
        $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "Profile Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $desigination = Desigination::where(['user_id' => $user_id, 'group_id' => $profilegrp_id])->first();
        if (!empty($desigination)) {

            $this->response['msg']          = 'Successfully Get Data';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $desigination;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Data Not Found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $desigination;

        return response()->json($this->response, $this->successStatus);
    }

    public function menu(Request $request)
    {
        $user_id = '';
        $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "Profile Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $menu = Menu::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->get();
        if (!empty($menu) && count($menu) > 0) {

            $this->response['msg']          = 'Successfully get menus';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $menu;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Menus Not Found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $menu;

        return response()->json($this->response, $this->successStatus);
    }

    public function company(Request $request)
    {
        $profilegrp_id = '';
        $profilegrp_id = $request->profilegrp_id;
        $val = 1;
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "Profile Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $companyId = ProfileGroup::select('company_id')->where('id', $profilegrp_id)->first();
        if (empty($companyId)) {
            $this->response['msg']                  = "Company Not Found";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $string = explode(',', $companyId->company_id);

        $comp = Company::whereIn('id', $string)->where('status', $val)->get();

        if (empty($comp)) {
            $this->response['msg']          = 'Company Not Found';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $comp;
            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Successfully Get Company';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $comp;

        return response()->json($this->response, $this->successStatus);
    }

    public function enquiry(Request $request)
    {
        $user_id = $name = $email = $subject = $message = $profileName = '';
        $user_id = $request->user_id;
        $name = $request->name;
        $email = $request->email;
        $subject = $request->subject;
        $message = $request->message;
        $profileName = $request->profile;
        
        if (empty($user_id)) {
            $this->response['msg']                  = "User Id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($name)) {
            $this->response['msg']                  = "Name is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($email)) {
            $this->response['msg']                  = "Email is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($message)) {
            $this->response['msg']                  = "Message Is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $validated = $request->validate([
            'name' => 'required|string',
            'user_id' => 'required',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);
        $card =  Vcard::create([
            'name' => $validated['name'],
            'user_id' => $validated['user_id'],
            'email' => $validated['email'],
            'subject' => $subject,
            'message' => $validated['message'],
            'profile_name' => $profileName,
        ]);
        if ($card) {

        $this->response['msg']          = 'Message Send Successfully';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = [];

        return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Message Not Send';
        $this->response['msg_type']     = 'fail';
        $this->response['data']         = [];

        return response()->json($this->response, $this->successStatus);
    }
}
