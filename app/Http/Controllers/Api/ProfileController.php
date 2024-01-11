<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log ;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; 
use App\Models\Otpmobile;
use App\Models\Otpemail;
use App\Models\User; 

 /*
 * Profile Flow API
 * Author: Mithilesh | mithilesh@maviator.com
 * Organisation : Brand Assets
 * Created : 15-Nov-2023
 * 
 * Profile api is used to updated and change profile information whatever you want.
 */
 
 class ProfileController extends Controller
 {
     
     /*
      * Fetch Userprofile
      */
     //var $fileUrl = 'https://appinventiv-development.s3.amazonaws.com';
     var $bypass = '123456';
     public function getProfile(Request $request) {
        
         $all = $request->all();
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1201;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1202;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         $imgpic = '';
         if(!empty($userd['pic'])) {
             $imgpic = s3base('profile').$userd['pic'];
         }
         $blnc = 0;
        
         $myccode = "";
         if(!empty($userd['ccode'])){
             $myccode = '+'.$userd['ccode'];
         }
         $data =  ['fname' =>$userd['fname'],
                 'lname' =>$userd['lname'],
                 'email' =>$userd['email'],
                 'ccode'=>$myccode,
                 'mobile' =>$userd['phone_number'],
                 'isemailverify' =>$userd['emailverify'],
                 'ismobileverify' =>$userd['mobileverify'],
                 'profilepic' =>$imgpic,
                 'referralcode'=>$userd['referralcode'],
                 'amount'=>$blnc,
                 'ismpin'=>$userd['ismpin'],
                 'mpin'=>$userd['mpin'],
                 'accverify'=>$userd['livestatus'],
         ];
         
         $valid['type'] = 'success';
         $valid['msg'] = trans('apimessage.showprofile');
         $valid['data'] = $data;
         $valid['code'] = 2200;
         Log::error($valid['code'].': '.$valid['msg']);
         return response()->json($valid,200);
     }
     
     public function changeMobOtp(Request $request) {
         $valid = ['type'=>'fail','msg'=>'','data'=>[]];
         $all = $request->all();
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1203;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         $mobile = "";
         if(!empty($all['mobile'])) {
             $mobile = strtolower(trim($all['mobile']));
         }
         if(empty($mobile)) {
             $valid['type'] = 'fail';
             $valid['code'] = 1205;
             $valid['msg'] = trans('apimessage.mob-req');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(!is_numeric($mobile)){
             $valid['type'] = 'fail';
             $valid['code'] = 1206;
             $valid['msg'] = trans('apimessage.mob-inv');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1207;
                 $valid['msg'] = trans('apimessage.mob-bet');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
         $ccode = "";
         if(!empty($all['ccode'])) {
             $ccode = strtolower(trim($all['ccode']));
             $ccode = str_replace("+","",$ccode);
             if(!is_numeric($ccode)){
                 $valid['type'] = 'fail';
                 $valid['code'] = 1011;
                 $valid['msg'] = 'Please enter valid code.';
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1054;
             $valid['msg'] = 'Please provide country code.';
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(User::checkMobile($mobile,$ccode)) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1208;
                 $valid['msg'] = trans('apimessage.mobile-assoc');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
         $otpcnt = Otpmobile::countOTP($mobile);
         if($otpcnt > 5) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1209;
                 $valid['msg'] = trans('apimessage.mob-max');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
         if(Otpmobile::generateOTP($ccode,$mobile,request()->ip(),3)) {
                 $valid['type'] = 'success';
                 $valid['code'] = 2201;
                 $valid['msg'] = trans('apimessage.mob-otp-sent');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,200);
         } else {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1210;
                 $valid['msg'] = trans('apimessage.mob-try');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
     }
     
     public function VerifyChangeMobOtp(Request $request) {
         $valid = ['type'=>'fail','msg'=>'','data'=>[]];
         $all = $request->all(); 
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1211;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1212;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         $mobile = "";
         if(!empty($all['mobile'])) {
             $mobile = strtolower(trim($all['mobile']));
         }
         $otp = "";
         if(!empty($all['otp'])) {
             $otp = strtolower(trim($all['otp']));
         }
         if(empty($mobile)) {
             $valid['type'] = 'fail';
             $valid['code'] = 1213;
             $valid['msg'] = trans('apimessage.mob-req');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(!is_numeric($mobile)){
             $valid['type'] = 'fail';
             $valid['code'] = 1214;
             $valid['msg'] = trans('apimessage.mob-inv');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(strlen($mobile) > 12 || strlen($mobile) < 9) {
             $valid['type'] = 'fail';
             $valid['code'] = 1215;
             $valid['msg'] = trans('apimessage.mob-bet');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         $ccode = "";
         if(!empty($all['ccode'])) {
             $ccode = strtolower(trim($all['ccode']));
             $ccode = str_replace("+","",$ccode);
             if(!is_numeric($ccode)){
                 $valid['type'] = 'fail';
                 $valid['code'] = 1011;
                 $valid['msg'] = 'Please enter valid code.';
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1054;
             $valid['msg'] = 'Please provide country code.';
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(empty($otp)) {
             $valid['type'] = 'fail';
             $valid['code'] = 1216;
             $valid['msg'] = trans('apimessage.otp-req');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(strlen($otp) > 6 || strlen($otp) < 6) {
             $valid['type'] = 'fail';
             $valid['code'] = 1217;
             $valid['msg'] = trans('apimessage.otp-len');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         $otpcnt = Otpmobile::getCurrentOtp($ccode,$mobile,$otp,3,$this->bypass);
         $validMsg = '';
         if(User::checkMobileIsThere($userId)) {
             $validMsg = "Mobile number is updated successfully.";
         } else {
             $validMsg = "Mobile number is added successfully.";
         }
         if($otpcnt) {
             if(User::updateMobile($userId,$mobile,$ccode)) {
                 $valid['type'] = 'success';
                 $valid['code'] = 2203;
                 $valid['msg'] = $validMsg;
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,200);
             } else {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1218;
                 $valid['msg'] = trans('apimessage.otp-inv');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1219;
             $valid['msg'] = trans('apimessage.otp-inv');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
     }
     
     /*
      * Request OTP
      * Parameter
      *   username = <email>
      * Validating 
      *   Email Format
      */
     public function changeEmailotp(Request $request) {
         $valid = ['type'=>'fail','msg'=>'','data'=>[]];
         $all = $request->all(); 
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1220;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1221;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         if(!isset($all['email'])) {
             $valid['type'] = 'fail';
             $valid['code'] = 1222;
             $valid['msg'] = trans('apimessage.req-email');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         $email = strtolower(trim($all['email']));
         if(strlen($email) > 45) {
             $valid['type'] = 'fail';
             $valid['code'] = 1223;
             $valid['msg'] = trans('apimessage.req-email2l');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1224;
                 $valid['msg'] = trans('apimessage.req-email-inv',['email'=>$all['email']]);//"'".$all['email']."' is invalid Email id";
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
         if(User::checkEmail($email)) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1225;
                 $valid['msg'] = trans('apimessage.email-assoc');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
         $otpcnt = Otpemail::countOTP($email);
         if($otpcnt > 10) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1226;
                 $valid['msg'] = trans('apimessage.otp-max');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
         if(Otpemail::generateOTP($email,request()->ip(),3)) {
                 $valid['type'] = 'success';
                 $valid['code'] = 2205;
                 $valid['msg'] = trans('apimessage.otp-sent');
                 Log::info($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,200);
         } else {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1227;
                 $valid['msg'] = trans('apimessage.otp-rtry');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
     }
     
     /*
      * verify OTP
      *  Parameter : 
      *      email, otp
      */
     public function verifyChangeEmailOtp(Request $request) {
         $valid = ['type'=>'fail','msg'=>'','data'=>[]];
         $all = $request->all(); 
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1231;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1232;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         $email = "";
         if(!empty($all['email'])) {
             $email = strtolower(trim($all['email']));
         }
         if(empty($email)) {
             $valid['type'] = 'fail';
             $valid['code'] = 1233;
             $valid['msg'] = trans('apimessage.req-email');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(strlen($email) > 45) {
             $valid['type'] = 'fail';
             $valid['code'] = 1234;
             $valid['msg'] = trans('apimessage.req-email2l');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1235;
                 $valid['msg'] = trans('apimessage.req-email-inv',['email'=>$all['email']]);
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
         }
         $otp = "";
         if(!empty($all['otp'])) {
             $otp = strtolower(trim($all['otp']));
         }
         if(empty($otp)) {
             $valid['type'] = 'fail';
             $valid['code'] = 1236;
             $valid['msg'] = trans('apimessage.otp-req');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(strlen($otp) > 6 || strlen($otp) < 6) {
             $valid['type'] = 'fail';
             $valid['code'] = 1237;
             $valid['msg'] = trans('apimessage.otp-len');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         $otpcnt = Otpemail::getEmailOtp($email,$otp,3,$this->bypass);
         $msgEml = '';
         if(User::checkEmailIsThere($userId)) {
             $msgEml = "Email is updated successfully.";
         } else {
             $msgEml = "Email is added successfully.";
         }
         if($otpcnt) {
             if(User::updateEmail($userId,$email)) {
                 $valid['type'] = 'success';
                 $valid['code'] = 2206;
                 $valid['msg'] = $msgEml;
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,200);
             } else {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1238;
                 $valid['msg'] = trans('apimessage.otp-inv');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
         }  else {
             $valid['type'] = 'fail';
             $valid['code'] = 1239;
             $valid['msg'] = trans('apimessage.otp-inv');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
     }
     
     public function updateProfile(Request $request) {
         $valid = ['type'=>'fail','msg'=>'','data'=>[]];
         $all = $request->all(); 
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1240;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1241;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         $fname = "";
         if(!empty($all['fname'])) {
             $fname = trim($all['fname']);
             if (strlen($fname)>25) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1246;
                 $valid['msg'] = trans('apimessage.fname-len');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
             if (!preg_match("/^[a-zA-Z]+$/", $fname)) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1046;
                 $valid['msg'] = trans('apimessage.fname-str');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
         } 
         $lname = "";
         if(!empty($all['lname'])) {
             $lname = trim($all['lname']);
             if (strlen($lname)>25) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1247;
                 $valid['msg'] = trans('apimessage.lname-len');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
         } 
         $username = "";
         if(!empty($all['username'])) {
             $username = strtolower(trim($all['username']));
             if($userd->username != $username) {
                 if (!preg_match("/^[a-zA-Z0-9\.\-]+$/", $username)) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1248;
                     $valid['msg'] = trans('apimessage.user-invalid');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                 }
                 if(strlen($username) > 50) {
                         $valid['type'] = 'fail';
                         $valid['code'] = 1249;
                         $valid['msg'] = trans('apimessage.user-max');
                         Log::error($valid['code'].': '.$valid['msg']);
                         return response()->json($valid,400);
                 }
                 $c = User::checkIsUserExhist($username);
                 if($c) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1250;
                     $valid['msg'] = trans('apimessage.user-exhist');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                 }
             }
         } 
         $imgpic = '';
         if($request->has('pic')) {
             if($request->file('pic')->getSize() > tenmbsize()) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1252;
                 $valid['msg'] = trans('apimessage.file-max');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
             $file = $request->file('pic');
             $allowedMimeTypes = ['image/jpeg','image/gif','image/png'];
             $contentType = $file->getMimeType();
             if(! in_array($contentType, $allowedMimeTypes) ) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1252;
                 $valid['msg'] = 'Image allowed only jpeg or png format';
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
             $stringfile = preg_replace('/\s+/', '_', $file->getClientOriginalName());
             $imgpic=time().'_public_'.$stringfile;
             $filePath = 'profile/' . $imgpic;
             Storage::disk('s3')->put($filePath, file_get_contents($file),'public');
         }
         $savingD = [];
         if($fname != "") {
             $savingD['fname'] = $fname;
         }
         if($lname != "") {
             $savingD['lname'] = $lname;
         }
        //  if($userd->username != $username) {
        //      if($username != "") {
        //          $savingD['username'] = $username;
        //      }
        //  }
         if($imgpic != "") {
             $savingD['profile_photo_path'] = $imgpic;
         }
         if(empty($savingD)) {
             $valid['type'] = 'fail';
             $valid['code'] = 1252;
             $valid['msg'] = trans('apimessage.profile-fail');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(User::updateProfile($userId,$savingD)) {
             $userd = User::where('id',$userId)->get()->first();
             $imgpic = '';
             if(!empty($userd['profile_photo_path'])) {
                 $imgpic = s3base('profile').$userd['profile_photo_path'];
             }
             $myccode = "";
             if(!empty($userd['ccode'])){
                 $myccode = '+'.$userd['ccode'];
             }
            //  $data =  ['fname' =>$userd['fname'],
            //          'lname' =>$userd['lname'],
            //          'email' =>$userd['email'],
            //          'ccode'=>$myccode,
            //          'mobile' =>$userd['mobile'],
            //          'username' =>$userd['username'],
            //          'isemailverify' =>$userd['emailverify'],
            //          'ismobileverify' =>$userd['mobileverify'],
            //          'profilepic' =>$imgpic,
            //          'referralcode'=>$userd['referralcode'],
            //          'accverify'=>$userd['livestatus'],
            //  ];
             $blnc = 0;
             $data =  ['fname' =>$userd['fname'],
                 'lname' =>$userd['lname'],
                 'email' =>$userd['email'],
                 'ccode'=>$myccode,
                 'mobile' =>$userd['phone_number'],
                 'isemailverify' =>$userd['emailverify'],
                 'ismobileverify' =>$userd['mobileverify'],
                 'profilepic' =>$imgpic,
                 'referralcode'=>$userd['referralcode'],
                 'amount'=>$blnc,
                 'ismpin'=>$userd['ismpin'],
                 'mpin'=>$userd['mpin'],
                 'accverify'=>$userd['livestatus'],
            ];
             $valid['type'] = 'success';
             $valid['msg'] = trans('apimessage.profile-success');
             $valid['data'] = $data;
             $valid['code'] = 2207;
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,200);
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1251;
             $valid['msg'] = trans('apimessage.profile-fail');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
     }
     
     public function changePassword(Request $request) {
         $valid = ['type'=>'fail','msg'=>'','data'=>[]];
         $all = $request->all();
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1253;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1254;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         $opassword = "";
         if(!empty($all['opassword'])) {
             $opassword = trim($all['opassword']);
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1255;
             $valid['msg'] = trans('apimessage.fname-req');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         $npassword = "";
         if(!empty($all['npassword'])) {
             $npassword = trim($all['npassword']);
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1256;
             $valid['msg'] = trans('apimessage.fname-req');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         $cpassword = "";
         if(!empty($all['cpassword'])) {
             $cpassword = trim($all['cpassword']);
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1257;
             $valid['msg'] = trans('apimessage.fname-req');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($npassword != $cpassword) {
             $valid['type'] = 'fail';
             $valid['code'] = 1258;
             $valid['msg'] = trans('apimessage.mismatch-pass');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if(strlen($npassword) < 8 && strlen($npassword) > 25) {
             $valid['type'] = 'fail';
             $valid['code'] = 1259;
             $valid['msg'] = trans('apimessage.mismatch-len');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         $user = User::findOrFail($userId);
         if (Hash::check($npassword, $user->password)) {
             $valid['type'] = 'fail';
             $valid['code'] = 1259.1;
             $valid['msg'] = "Choose a Different Password.";
             Log::error($valid['code'].': '.$valid['msg']);  
             return response()->json($valid,400);
         }
         if (Hash::check($opassword, $user->password)) {
              $user->fill([
                     'password' => Hash::make($npassword)
              ])->save();
             $valid['type'] = 'success';
             $valid['code'] = 2208;
             $valid['msg'] = trans('apimessage.pass-success');
             Log::info($valid['code'].': '.$valid['msg']);
             return response()->json($valid,200);
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1260;
             $valid['msg'] = trans('apimessage.pass-fail');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);    
         }
     }
     
     public function closeAccount(Request $request) {
         $valid = ['type'=>'fail','msg'=>'','data'=>[]];
         $all = $request->all();
         $userId = self::validateToken($request);
         if(!$userId) {
             $valid['type'] = 'fail';
             $valid['code'] = 1261;
             $valid['msg'] = trans('apimessage.token-exp');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,401);
         }
         $userd = User::where('id',$userId)->get()->first();
         if(empty($userd)){
             $valid['type'] = 'fail';
             $valid['code'] = 1262;
             $valid['msg'] = trans('apimessage.invalid-user');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
         if($userd->status > 1) {
             $valid['type'] = 'fail';
             $valid['code'] = 1204;
             $valid['msg'] = trans('apimessage.acc-block-freez');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,405);
         }
         if(User::closeAccount($userId)) {
             $valid['type'] = 'success';
             $valid['code'] = 2209;
             $valid['msg'] = trans('apimessage.closed-success');
             Log::info($valid['code'].': '.$valid['msg']);
             return response()->json($valid,200);
         } else {
             $valid['type'] = 'fail';
             $valid['code'] = 1263;
             $valid['msg'] = trans('apimessage.profile-fail');
             Log::error($valid['code'].': '.$valid['msg']);
             return response()->json($valid,400);
         }
     }
     
     private function validateToken(Request $request) {
        $access_token = $request->header('Authorization');
         $isvalid = false;
         if(empty($access_token)) {
             return $isvalid;
         }
         
         try {
             // break up the string to get just the token
             $auth_header = explode(' ', $access_token);
             if(!isset($auth_header[1])){
                  return $isvalid;
             }
             $token = $auth_header[1];
             // break up the token into its three parts
             $token_parts = explode('.', $token);
             $token_header = $token_parts[1];
             if(!isset($token_parts[1])){
                  return $isvalid;
             }
             
             // base64 decode to get a json string
             $token_header_json = base64_decode($token_header);
             if(empty($token_header_json)){
                  return $isvalid;
             }
             // then convert the json to an array
             $token_header_array = json_decode($token_header_json, true);
             if(!isset($token_header_array['jti'])) {
                  return $isvalid;
             }
             
             $user_token = $token_header_array['jti'];
             // find the user ID from the oauth access token table
             
             $user_id = DB::table('oauth_access_tokens')->where('id', $user_token)->first();
             if(empty($user_id)) {
                  return $isvalid;
             }
             $currentDate = date('Y-m-d H:i:s');
             $tokenExpireDate = date($user_id->expires_at);
             $isAuthenticated = $tokenExpireDate > $currentDate ? "yes" : "no";
             if($isAuthenticated == "no"){
                  return $isvalid;
             }
             return $user_id->user_id;
         } catch (OAuthServerException $e) {
             return $isvalid;
         }
     }
 
     //Logging
     /*
         Log::emergency($message);
         Log::alert($message);
         Log::critical($message);
         Log::error($message);
         Log::warning($message);
         Log::notice($message);
         Log::info($message);
         Log::debug($message);
      */
 }
