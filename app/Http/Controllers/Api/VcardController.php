<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class VcardController extends Controller
{

    public $successStatus                   = 200;
    public $failStatus                      = 400;
    public $response                        = ['msg' => '', 'msg_type' => 'success', 'data' => [], 'error' => ''];

    public function gallery(Request $request)
    {
        $user_id = '';
        $profilegrp_id = '';
        $user_id = $request->user_id;
        $profilegrp_id = $request->profilegrp_id;
        if (empty($user_id)) {
            $this->response['msg']                  = "User_id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        if (empty($profilegrp_id)) {
            $this->response['msg']                  = "profilegrp_id is Missing";
            $this->response['msg_type']             = "fail";
            $this->response['data']                 = [];
            return response()->json($this->response, $this->failStatus);
        }
        $gallery = Gallery::where(['user_id' => $user_id, 'profile_group_id' => $profilegrp_id])->get();
        if (!empty($gallery) && count($gallery) > 0) {

            $this->response['msg']          = 'Successfully get images';
            $this->response['msg_type']     = 'success';
            $this->response['data']         = $gallery;

            return response()->json($this->response, $this->successStatus);
        }

        $this->response['msg']          = 'Images not found';
        $this->response['msg_type']     = 'success';
        $this->response['data']         = $gallery;

        return response()->json($this->response, $this->successStatus);
    }
}
