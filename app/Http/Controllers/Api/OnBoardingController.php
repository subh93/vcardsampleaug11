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
 * Onboarding Flow API
 * Author: Mithilesh | mithilesh@maviator.com
 * Organisation : Brand Assets
 * Created : 15-Nov-2023
 * 
 * OnBoarding api is used to verify user using mobile with otp and email with otp 
 * Register the user to onboard into the system
 */

class OnBoardingController extends Controller {
    /*
     * Sign Up
     * Parameter : 
     *      username, password, name
     * Validation : 
     *      Validate Email and mobile number then registration.
     */
    var $bypass = '123456';
    //var $fileUrl = 'https://locowiz-development.s3.amazonaws.com';
    public function signup(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        $fname = "";
        if(!empty($all['fname'])) {
            $fname = trim($all['fname']);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1040;
            $valid['msg'] = trans('apimessage.fname-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $lname = "";
        if(!empty($all['lname'])) {
            $lname = trim($all['lname']);
        } 
        $email = "";
        if(!empty($all['email'])) {
            $email = strtolower(trim($all['email']));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1052;
                    $valid['msg'] = trans('apimessage.req-email-inv');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            if(strlen($email) > 45) {
                $valid['type'] = 'fail';
                $valid['code'] = 1051;
                $valid['msg'] = trans('apimessage.req-email2l');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        } 
        $mobile = "";
        $ccode = "";
        if(!empty($all['mobile'])) {
            $mobile = strtolower(trim($all['mobile']));
            if(!is_numeric($mobile)){
                $valid['type'] = 'fail';
                $valid['code'] = 1054;
                $valid['msg'] = trans('apimessage.mob-inv');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = trans('apimessage.mob-bet');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            if(!empty($all['ccode'])) {
                $ccode = strtolower(trim($all['ccode']));
                $ccode = str_replace("+","",$ccode);
                if(!is_numeric($ccode)) {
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
        }
        if(empty($mobile) && empty($email)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1053;
                $valid['msg'] = trans('apimessage.emailmob-req');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        // $username = "";
        // if(!empty($all['username'])) {
        //     $username = strtolower(trim($all['username']));
        // } else {
        //     $valid['type'] = 'fail';
        //     $valid['code'] = 1044;
        //     $valid['msg'] = trans('apimessage.username-req');
        //     Log::error($valid['code'].': '.$valid['msg']);
        //     return response()->json($valid,400);
        // }
        $pass = "";
        if(!empty($all['password'])) {
            $pass = trim($all['password']);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1045;
            $valid['msg'] = trans('apimessage.pass-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $rcode = "";
        if(!empty($all['rcode'])) {
            $rcode = trim($all['rcode']);
        }
        
        if (!preg_match("/^[a-zA-Z]+$/", $fname)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1046;
            $valid['msg'] = trans('apimessage.fname-str');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(!empty($lname)) {
            if (!preg_match("/^[a-zA-Z]+$/", $lname)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1047;
                $valid['msg'] = trans('apimessage.lname-str');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        if (strlen($fname)>25) {
            $valid['type'] = 'fail';
            $valid['code'] = 1048;
            $valid['msg'] = trans('apimessage.fname-len');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if (strlen($lname)>25) {
            $valid['type'] = 'fail';
            $valid['code'] = 1049;
            $valid['msg'] = trans('apimessage.lname-len');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
                
        // if (!preg_match("/^[a-zA-Z0-9\.\-]+$/", $username)) {
        //     $valid['type'] = 'fail';
        //     $valid['code'] = 1056;
        //     $valid['msg'] = trans('apimessage.user-invalid');
        //     Log::error($valid['code'].': '.$valid['msg']);
        //     return response()->json($valid,400);
        // }
        // if(strlen($username) > 50) {
        //         $valid['type'] = 'fail';
        //         $valid['code'] = 1057;
        //         $valid['msg'] = trans('apimessage.user-max');
        //         Log::error($valid['code'].': '.$valid['msg']);
        //         return response()->json($valid,400);
        // }
        
        $ntype  = "";
        $nkey  = "";
        if(!empty($all['ntype'])) {
            $ntype = strtolower(trim($all['ntype']));                                                    
            if(!is_numeric($ntype)){
                $valid['type'] = 'fail';
                $valid['code'] = 1054;
                $valid['msg'] = 'Use only numeric value. 1-android, 2-ios, 3-web javascript, 4-other';
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(!in_array($ntype,[1,2,3,4])) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = 'Use only numeric value. 1-android, 2-ios, 3-web javascript, 4-other';
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            if(!empty($all['nkey'])) {
                $nkey = trim($all['nkey']);
            } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1055;
                $valid['msg'] = 'Please provide device notification key. for sending notification.';
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        
        // $c = User::checkIsUserExhist($username);
        // if($c) {
        //     $valid['type'] = 'fail';
        //     $valid['code'] = 1058;
        //     $valid['msg'] = trans('apimessage.user-exhist');
        //     Log::error($valid['code'].': '.$valid['msg']);
        //     return response()->json($valid,400);
        // }
        $isVEmail = false;
        if(!empty($email)) {
            $findEmail = User::checkEmail($email);
            if($findEmail) {
                $valid['type'] = 'fail';
                $valid['code'] = 1059;
                $valid['msg'] = trans('apimessage.email-exhist');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            $isVEmail = Otpemail::checkEmailVerified($email);
        }
        $isVMob = false;
        
        if(!empty($mobile)) {
            $findMob = User::checkMobile($mobile);
            //echo $findMob;exit;
            if($findMob) {
                $valid['type'] = 'fail';
                $valid['code'] = 1060;
                $valid['msg'] = trans('apimessage.mobile-exhist');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            $isVMob = Otpmobile::checkMobileVerified($mobile,$ccode);
        }
        if(strlen($pass) < 8 && strlen($pass) > 16) {
                $valid['type'] = 'fail';
                $valid['code'] = 1061;
                $valid['msg'] = trans('apimessage.pass-max');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        
        if(!$isVEmail && !$isVMob) {
                $valid['type'] = 'fail';
                $valid['code'] = 1064;
                $valid['msg'] = trans('apimessage.both-e-m-notv');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }

        //Referal Program added.
        $refuserid = "";
        if($rcode != "") {
            $refuserid = User::getUserIdFromRef($rcode);
            if(empty($refuserid)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1065;
                $valid['msg'] = trans('apimessage.ref-issue');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            $savingD['referbycode'] = $rcode;
            if(!empty($refuserid)) {
                $savingD['referbyid'] = $refuserid;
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
            if(!in_array($contentType, $allowedMimeTypes) ) {
                $valid['type'] = 'fail';
                $valid['code'] = 1252;
                $valid['msg'] = 'Image allowed only jpeg or png format';
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            $stringfile = preg_replace('/\s+/', '', $file->getClientOriginalName());
            $imgpic=time().'_public_'.$stringfile;
            $filePath = 'profile/' . $imgpic;
            Storage::disk('s3')->put($filePath, file_get_contents($file),'public');
        }
        $savingD['fname'] = $fname;
        $savingD['lname'] = $lname;
        $savingD['email'] = $email;
        if(!empty($mobile)) {
            $savingD['phone_number'] = $mobile;
            $savingD['ccode'] = $ccode;
            $savingD['ccwithmobile'] = $ccode.$mobile;
        }
        $savingD['emailverify'] = $isVEmail;
        $savingD['mobileverify'] = $isVMob;
       // $savingD['username'] = $username;
        $savingD['password'] = Hash::make($pass);
        $savingD['remember_token'] = Str::random(50);
        $savingD['role_id'] = 9;       // normal user fo
        if($imgpic != "") {
            $savingD['profile_photo_path'] = $imgpic;
        }
        $savingD['bonusjoined'] = 0;        
        $savingD['bonusmemberadd'] = 0;
        $bytes = random_bytes(4);
        $encoded = base64_encode($bytes);
        $stripped = str_replace(['=', '+', '/'], '', $encoded);
        $prefix = strtolower(substr($fname, 0, 3));
        $refcode = $stripped;
        $savingD['referralcode'] = strtolower($refcode);
        $savingD['ipaddress'] = request()->ip();
        $savingD['livestatus'] =1;
        if(!empty($nkey)) {
            $savingD['ntype'] =$ntype;
            $savingD['nkey'] =$nkey;
        }
        
        $userd = User::create($savingD);
        if(!empty($mobile)){
            // $sendsms = '+'.trim($ccode).trim($mobile);
            // sendMessage('Welcome to Application Notification!  Msg & Data rates apply. 1 msg/ user request. Reply HELP for help, STOP to cancel.',
            //         $sendsms,'Welcome Message',$userd['id']);
        }
        if(empty($userd)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1063;
            $valid['msg'] = "Fail to register, please contact administrator.";
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(Auth::loginUsingId($userd['id'], true)) {
            if($userd) {
                $token = $userd->createToken('Access Token');
                $valid['type'] = 'success';
                $valid['code'] = 2011;
                $valid['msg'] = trans('apimessage.signsucc');
                Log::error($valid['code'].': '.$valid['msg']);
                $imgpic = '';
                if(!empty($userd['pic'])) {
                     $imgpic = s3base('profile').$userd['pic'];
                }
                $myccode = "";
                if(!empty($userd['ccode'])){
                    $myccode = '+'.$userd['ccode'];
                }
                $blnc = 0;
                $valid['data'] = [
                    'token' =>$token->plainTextToken,
                    'fname' =>ucfirst($userd['fname']),
                    'lname' =>ucfirst($userd['lname']),
                    'email' =>$userd['email'],
                    'mobile' =>$userd['phone_number'],
                    'ccode' =>$myccode,
                    // 'username' =>$userd['username'],
                    'isemailverify' =>$userd['emailverify'],
                    'ismobileverify' =>$userd['mobileverify'],
                    'profilepic' =>$imgpic,
                    'referralcode'=>$userd['referralcode'],
                    //'pkey'=>$userd['remember_token'],
                    'amount'=>$blnc,
                ];
                return response()->json($valid,200);
            } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1063;
                $valid['msg'] = trans('apimessage.signtry');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        } else {
            $valid['type'] = 'success';
            $valid['code'] = 2001;
            $valid['msg'] = "You have successfully registered, You are able to login now. Please login.";
            Log::info($valid['code'].': '.$valid['msg']);
            return response()->json($valid,200);
        }
    }
    
    /*
     * Request OTP
     * Parameter
     *   username = <email>
     * Validating 
     *   Email Format
     */
    public function emailotp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        if(!isset($all['email'])) {
            $valid['type'] = 'fail';
            $valid['code'] = 1000;
            $valid['msg'] = trans('apimessage.req-email');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $email = strtolower(trim($all['email']));
        if(strlen($email) > 45) {
            $valid['type'] = 'fail';
            $valid['code'] = 1001;
            $valid['msg'] = trans('apimessage.req-email2l');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1002;
                $valid['msg'] = trans('apimessage.req-email-inv',['email'=>$all['email']]);//"'".$all['email']."' is invalid Email id";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        if(User::checkEmail($email)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1003;
            $valid['msg'] = trans('apimessage.email-exhist');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        
        $otpcnt = Otpemail::countOTP($email);
        
        if($otpcnt > 10) {
                $valid['type'] = 'fail';
                $valid['code'] = 1003;
                $valid['msg'] = trans('apimessage.otp-max');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        if(Otpemail::generateOTP($email,request()->ip())) {
                $valid['type'] = 'success';
                $valid['code'] = 2001;
                $valid['msg'] = trans('apimessage.otp-sent');
                Log::info($valid['code'].': '.$valid['msg']);
                return response()->json($valid,200);
        } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1004;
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
    public function verifyEmailOtp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        $email = "";
        if(!empty($all['email'])) {
            $email = strtolower(trim($all['email']));
        }
        if(empty($email)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1020;
            $valid['msg'] = trans('apimessage.req-email');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($email) > 45) {
            $valid['type'] = 'fail';
            $valid['code'] = 1021;
            $valid['msg'] = trans('apimessage.req-email2l');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1022;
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
            $valid['code'] = 1023;
            $valid['msg'] = trans('apimessage.otp-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($otp) > 6 || strlen($otp) < 6) {
            $valid['type'] = 'fail';
            $valid['code'] = 1024;
            $valid['msg'] = trans('apimessage.otp-len');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        //Referal Program added.
        $rcode = "";
        if(!empty($all['rcode'])) {
            $rcode = trim($all['rcode']);
        }
        $refuserid = "";
        $savingD = [];
        if($rcode != "") {
            $refuserid = User::getUserIdFromRef($rcode);
            if(empty($refuserid)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1065;
                $valid['msg'] = trans('apimessage.ref-issue');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            $savingD['referbycode'] = $rcode;
            if(!empty($refuserid)) {
                $savingD['referbyid'] = $refuserid;
            }
        }
        $otpcnt = Otpemail::getEmailOtp($email,$otp,1,$this->bypass);
        if($otpcnt) {
            // registraion 
            $savingD['email'] = $email;
            $savingD['emailverify'] = 1;
            $savingD['mobileverify'] = 0;
            // $savingD['username'] = $username;
            // $savingD['password'] = Hash::make(Str::random(50));
            $savingD['remember_token'] = Str::random(50);
            $savingD['role_id'] = 3;       // normal user fo
            $savingD['bonusjoined'] = 0;        
            $savingD['bonusmemberadd'] = 0;
            $bytes = random_bytes(4);
            $encoded = base64_encode($bytes);
            $stripped = str_replace(['=', '+', '/'], '', $encoded);
            //$prefix = strtolower(substr($fname, 0, 3));
            $refcode = $stripped;
            $savingD['referralcode'] = strtolower($refcode);
            $savingD['ipaddress'] = request()->ip();
            $savingD['livestatus'] =1;
            // if(!empty($nkey)) {
            //     $savingD['ntype'] =$ntype;
            //     $savingD['nkey'] =$nkey;
            // } 
            $userd = User::create($savingD);
            if(Auth::loginUsingId($userd['id'], true)) {
                if($userd) {
                    $token = $userd->createToken('Access Token')->accessToken;
                    $valid['type'] = 'success';
                    $valid['code'] = 2011;
                    $valid['msg'] = trans('apimessage.signsucc');
                    Log::error($valid['code'].': '.$valid['msg']);
                    $imgpic = '';
                    if(!empty($userd['pic'])) {
                         $imgpic = s3base('profile').$userd['pic'];
                    }
                    $myccode = "";
                    if(!empty($userd['ccode'])){
                        $myccode = '+'.$userd['ccode'];
                    }
                    $blnc = 0;
                    $valid['data'] = [
                        'token' =>$token,
                        'fname' =>ucfirst($userd['fname']),
                        'lname' =>ucfirst($userd['lname']),
                        'email' =>$userd['email'],
                        'mobile' =>$userd['phone_number'],
                        'ccode' =>$myccode,
                        // 'username' =>$userd['username'],
                        'isemailverify' =>$userd['emailverify'],
                        'ismobileverify' =>$userd['mobileverify'],
                        'profilepic' =>$imgpic,
                        'referralcode'=>$userd['referralcode'],
                        //'pkey'=>$userd['remember_token'],
                        'amount'=>$blnc,
                    ];
                    return response()->json($valid,200);
                } else {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1063;
                    $valid['msg'] = trans('apimessage.signtry');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
            } else {
                $valid['type'] = 'success';
                $valid['code'] = 2004;
                $valid['msg'] = "You have successfully registered.";
                Log::info($valid['code'].': '.$valid['msg']);
                return response()->json($valid,200);

                // $valid['type'] = 'success';
                // $valid['code'] = 2004;
                // $valid['msg'] = trans('apimessage.otp-suc');
                // Log::error($valid['code'].': '.$valid['msg']);
                // return response()->json($valid,200);
            }
            $valid['type'] = 'success';
            $valid['code'] = 2003;
            $valid['msg'] = trans('apimessage.otp-suc');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,200);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1025;
            $valid['msg'] = trans('apimessage.otp-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
    }
    /*
     * Request OTP
     * Parameter
     *   username =  <mobile>
     * Validating 
     *   Mobile Format  
     */
    public function mobileotp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all();
        $headers = $request->header();
        if(!$this->validateHeader($headers)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1000;
            $valid['msg'] = trans('apimessage.inv-hdr');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $mobile = "";
        if(!empty($all['mobile'])) {
            $mobile = strtolower(trim($all['mobile']));
        }
        if(empty($mobile)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1010;
            $valid['msg'] = trans('apimessage.mob-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(!is_numeric($mobile)){
            $valid['type'] = 'fail';
            $valid['code'] = 1011;
            $valid['msg'] = trans('apimessage.mob-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                $valid['type'] = 'fail';
                $valid['code'] = 1012;
                $valid['msg'] = trans('apimessage.mob-bet');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        $ccode = "";
        if(!empty($all['ccode'])) {
            $ccode = strtolower(trim($all['ccode']));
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
            $status = User::checkMobileIsActive($mobile,$ccode);
            // P($status);
            if($status == 2) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1073;
                        $valid['msg'] = trans('apimessage.frozen');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
            }
            if($status == 3) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1073;
                        $valid['msg'] = "You have closed your account ; for any further query kindly contact admin@application.com";
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
            }
            $valid['type'] = 'fail';
            $valid['code'] = 1003;
            $valid['msg'] = trans('apimessage.mobile-exhist');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        
        $otpcnt = Otpmobile::countOTP($mobile);
//        if($otpcnt > 5) {
//                $valid['type'] = 'fail';
//                $valid['code'] = 1013;
//                $valid['msg'] = trans('apimessage.mob-max');
//                Log::error($valid['code'].': '.$valid['msg']);
//                return response()->json($valid,400);
//        }
        if(Otpmobile::generateOTP($ccode,$mobile,request()->ip())) {
                $valid['type'] = 'success';
                $valid['code'] = 2002;
                $valid['msg'] = trans('apimessage.mob-otp-sent');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,200);
        } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1014;
                $valid['msg'] = trans('apimessage.mob-try');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        exit;
    }
    /*
     * verify OTP
     *  Parameter : 
     *      mobile, otp
     */
    public function verifyMobileOtp(Request $request) {

        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        $headers = $request->header();
        if(!$this->validateHeader($headers)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1000;
            $valid['msg'] = trans('apimessage.inv-hdr');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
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
            $valid['code'] = 1030;
            $valid['msg'] = trans('apimessage.mob-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(!is_numeric($mobile)){
            $valid['type'] = 'fail';
            $valid['code'] = 1031;
            $valid['msg'] = trans('apimessage.mob-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($mobile) > 12 || strlen($mobile) < 9) {
            $valid['type'] = 'fail';
            $valid['code'] = 1032;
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
            $valid['code'] = 1033;
            $valid['msg'] = trans('apimessage.otp-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($otp) > 6 || strlen($otp) < 6) {
            $valid['type'] = 'fail';
            $valid['code'] = 1034;
            $valid['msg'] = trans('apimessage.otp-len');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
         //Referal Program added.
         $rcode = "";
         if(!empty($all['rcode'])) {
             $rcode = trim($all['rcode']);
         }
         $refuserid = "";
         $savingD = [];
         if($rcode != "") {
             $refuserid = User::getUserIdFromRef($rcode);
             if(empty($refuserid)) {
                 $valid['type'] = 'fail';
                 $valid['code'] = 1065;
                 $valid['msg'] = trans('apimessage.ref-issue');
                 Log::error($valid['code'].': '.$valid['msg']);
                 return response()->json($valid,400);
             }
             $savingD['referbycode'] = $rcode;
             if(!empty($refuserid)) {
                 $savingD['referbyid'] = $refuserid;
             }
         }
        $otpcnt = Otpmobile::getCurrentOtp($ccode,$mobile,$otp,1,$this->bypass);
        if($otpcnt) {
            // registraion 
            if(!empty($mobile)) {
                $savingD['phone_number'] = $mobile;
                $savingD['ccode'] = $ccode;
                $savingD['ccwithmobile'] = $ccode.$mobile;
            }
            $savingD['emailverify'] = 0;
            $savingD['mobileverify'] = 1;
            // $savingD['username'] = $username;
            // $savingD['password'] = Hash::make(Str::random(50));
            $savingD['remember_token'] = Str::random(50);
            $savingD['role_id'] = 3;       // normal user fo
            
            $savingD['bonusjoined'] = 0;        
            $savingD['bonusmemberadd'] = 0;
            $bytes = random_bytes(4);
            $encoded = base64_encode($bytes);
            $stripped = str_replace(['=', '+', '/'], '', $encoded);
            //$prefix = strtolower(substr($fname, 0, 3));
            $refcode = $stripped;
            $savingD['referralcode'] = strtolower($refcode);
            $savingD['ipaddress'] = request()->ip();
            $savingD['livestatus'] =1;
            // if(!empty($nkey)) {
            //     $savingD['ntype'] =$ntype;
            //     $savingD['nkey'] =$nkey;
            // } 
            $userd = User::create($savingD);
            if(Auth::loginUsingId($userd['id'], true)) {
                if($userd) {
                    $token = $userd->createToken('Access Token')->accessToken;
                    $valid['type'] = 'success';
                    $valid['code'] = 2011;
                    $valid['msg'] = trans('apimessage.signsucc');
                    Log::error($valid['code'].': '.$valid['msg']);
                    $imgpic = '';
                    if(!empty($userd['pic'])) {
                         $imgpic = s3base('profile').$userd['pic'];
                    }
                    $myccode = "";
                    if(!empty($userd['ccode'])){
                        $myccode = '+'.$userd['ccode'];
                    }
                    $blnc = 0;
                    $valid['data'] = [
                        'token' =>$token,
                        'fname' =>ucfirst($userd['fname']),
                        'lname' =>ucfirst($userd['lname']),
                        'email' =>$userd['email'],
                        'mobile' =>$userd['phone_number'],
                        'ccode' =>$myccode,
                        // 'username' =>$userd['username'],
                        'isemailverify' =>$userd['emailverify'],
                        'ismobileverify' =>$userd['mobileverify'],
                        'profilepic' =>$imgpic,
                        'referralcode'=>$userd['referralcode'],
                        //'pkey'=>$userd['remember_token'],
                        'amount'=>$blnc,
                    ];
                    return response()->json($valid,200);
                } else {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1063;
                    $valid['msg'] = trans('apimessage.signtry');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
            } else {
                $valid['type'] = 'success';
                $valid['code'] = 2004;
                $valid['msg'] = "You have successfully registered.";
                Log::info($valid['code'].': '.$valid['msg']);
                return response()->json($valid,200);

                // $valid['type'] = 'success';
                // $valid['code'] = 2004;
                // $valid['msg'] = trans('apimessage.otp-suc');
                // Log::error($valid['code'].': '.$valid['msg']);
                // return response()->json($valid,200);
            }
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1035;
            $valid['msg'] = trans('apimessage.otp-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
    }
    /*
     * Request OTP
     * Parameter
     * username =  <mobile>
     * Validating 
     * Mobile Format  
     */
    public function usernameotp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        $username = "";
        if(!empty($all['username'])) {
            $username = strtolower(trim($all['username']));
        }
        $otptype = "";
        $otptype = 1;
        $UserW[] = ['username','=',$username];
        $dataU = User::where($UserW)->get()->first();
        if(empty($dataU)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1003;
                $valid['msg'] = "Enter valid Username";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        $mobile = $dataU->mobile;
        $ccode = $dataU->ccode;
        $email = $dataU->email;
        if(!empty($email)) {
            $otptype = 1;
        } else {
            $otptype = 2;
        }
        if(empty($otptype)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1003;
                $valid['msg'] = "Enter valid otptype - 1-email, 2-mobile, 3-both";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        
        if($otptype == 1) {
            if(empty($email)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1013;
                    $valid['msg'] = "Email not exhist.";
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            $otpcnt = Otpemail::countOTP($email);
            if($otpcnt > 10) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1003;
                    $valid['msg'] = trans('apimessage.otp-max');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            if(Otpemail::generateOTP($email,request()->ip(),2)) {
                    $valid['type'] = 'success';
                    $valid['code'] = 2001;
                    $valid['otptype'] = $otptype;
                    $valid['email'] = $email;
                    $valid['mobile'] = $mobile;
                    $valid['msg'] = trans('apimessage.otp-sent');
                    Log::info($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,200);
            } else {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1004;
                    $valid['msg'] = trans('apimessage.otp-rtry');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            
        }
        if($otptype == 2) {
            if(empty($mobile)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1013;
                    $valid['msg'] = "Mobile number not exhist.";
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            $otpcnt = Otpmobile::countOTP($mobile);
//            if($otpcnt > 5) {
//                    $valid['type'] = 'fail';
//                    $valid['code'] = 1013;
//                    $valid['msg'] = trans('apimessage.mob-max');
//                    Log::error($valid['code'].': '.$valid['msg']);
//                    return response()->json($valid,400);
//            }
            if(Otpmobile::generateOTP($ccode,$mobile,request()->ip())) {
                    $valid['type'] = 'success';
                    $valid['code'] = 2002;
                    $valid['otptype'] = $otptype;
                    $valid['email'] = $email;
                    $valid['mobile'] = $mobile;
                    $valid['msg'] = trans('apimessage.mob-otp-sent');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,200);
            } else {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1014;
                    $valid['msg'] = trans('apimessage.mob-try');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
        }
        if($otptype == 3) {
            if(empty($mobile)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1013;
                    $valid['msg'] = "Mobile number not exhist.";
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            if(empty($email)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1013;
                    $valid['msg'] = "Email not exhist.";
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            $otpcnt = Otpmobile::countOTP($mobile);
//            if($otpcnt > 5) {
//                    $valid['type'] = 'fail';
//                    $valid['code'] = 1013;
//                    $valid['msg'] = trans('apimessage.mob-max');
//                    Log::error($valid['code'].': '.$valid['msg']);
//                    return response()->json($valid,400);
//            }
            $otpcnt = Otpemail::countOTP($email);
            if($otpcnt > 10) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1003;
                    $valid['msg'] = trans('apimessage.otp-max');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            Otpemail::generateOTP($email,request()->ip());
            Otpmobile::generateOTP($ccode,$mobile,request()->ip());
                    
            $valid['type'] = 'success';
            $valid['code'] = 2002;
            $valid['msg'] = "OTP sent to registered email and otp";
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,200);
            
        }
        // End Mobile
        
    }
    /*
     * verify OTP
     *  Parameter : 
     *      mobile, otp
     */
    public function verifyUsernameOtp(Request $request) {

        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        $headers = $request->header();
        if(!$this->validateHeader($headers)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1000;
            $valid['msg'] = trans('apimessage.inv-hdr');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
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
            $valid['code'] = 1030;
            $valid['msg'] = trans('apimessage.mob-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(!is_numeric($mobile)){
            $valid['type'] = 'fail';
            $valid['code'] = 1031;
            $valid['msg'] = trans('apimessage.mob-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($mobile) > 12 || strlen($mobile) < 9) {
            $valid['type'] = 'fail';
            $valid['code'] = 1032;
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
            $valid['code'] = 1033;
            $valid['msg'] = trans('apimessage.otp-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($otp) > 6 || strlen($otp) < 6) {
            $valid['type'] = 'fail';
            $valid['code'] = 1034;
            $valid['msg'] = trans('apimessage.otp-len');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $otpcnt = Otpmobile::getCurrentOtp($ccode,$mobile,$otp,1,$this->bypass);
        if($otpcnt) {

            // registraion 
            if(!empty($mobile)) {
                $savingD['phone_number'] = $mobile;
                $savingD['ccode'] = $ccode;
                $savingD['ccwithmobile'] = $ccode.$mobile;
            }
            $savingD['emailverify'] = 0;
            $savingD['mobileverify'] = 1;
            // $savingD['username'] = $username;
            $savingD['password'] = Hash::make(Str::random(50));
            $savingD['remember_token'] = Str::random(50);
            $savingD['role_id'] = 9;       // normal user fo
            
            $savingD['bonusjoined'] = 0;        
            $savingD['bonusmemberadd'] = 0;
            $bytes = random_bytes(4);
            $encoded = base64_encode($bytes);
            $stripped = str_replace(['=', '+', '/'], '', $encoded);
            //$prefix = strtolower(substr($fname, 0, 3));
            $refcode = $stripped;
            $savingD['referralcode'] = strtolower($refcode);
            $savingD['ipaddress'] = request()->ip();
            $savingD['livestatus'] =1;
            // if(!empty($nkey)) {
            //     $savingD['ntype'] =$ntype;
            //     $savingD['nkey'] =$nkey;
            // } 
            $userd = User::create($savingD);
            if(Auth::loginUsingId($userd['id'], true)) {
                if($userd) {
                    $token = $userd->createToken('Access Token')->accessToken;
                    $valid['type'] = 'success';
                    $valid['code'] = 2011;
                    $valid['msg'] = trans('apimessage.signsucc');
                    Log::error($valid['code'].': '.$valid['msg']);
                    $imgpic = '';
                    if(!empty($userd['pic'])) {
                         $imgpic = s3base('profile').$userd['pic'];
                    }
                    $myccode = "";
                    if(!empty($userd['ccode'])){
                        $myccode = '+'.$userd['ccode'];
                    }
                    $blnc = 0;
                    $valid['data'] = [
                        'token' =>$token,
                        'fname' =>ucfirst($userd['fname']),
                        'lname' =>ucfirst($userd['lname']),
                        'email' =>$userd['email'],
                        'mobile' =>$userd['phone_number'],
                        'ccode' =>$myccode,
                        // 'username' =>$userd['username'],
                        'isemailverify' =>$userd['emailverify'],
                        'ismobileverify' =>$userd['mobileverify'],
                        'profilepic' =>$imgpic,
                        'referralcode'=>$userd['referralcode'],
                        //'pkey'=>$userd['remember_token'],
                        'amount'=>$blnc,
                    ];
                    return response()->json($valid,200);
                } else {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1063;
                    $valid['msg'] = trans('apimessage.signtry');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
            } else {
                $valid['type'] = 'success';
                $valid['code'] = 2004;
                $valid['msg'] = "You have successfully registered.";
                Log::info($valid['code'].': '.$valid['msg']);
                return response()->json($valid,200);

                // $valid['type'] = 'success';
                // $valid['code'] = 2004;
                // $valid['msg'] = trans('apimessage.otp-suc');
                // Log::error($valid['code'].': '.$valid['msg']);
                // return response()->json($valid,200);
            }
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1035;
            $valid['msg'] = trans('apimessage.otp-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
    }
    
    /*
     * Update check and update key
     */
    public function login(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all();
        $email = "";
        $mobile = "";
        if(empty($all['username'])) {
            $valid['type'] = 'fail';
            $valid['code'] = 1052;
            $valid['msg'] = trans('apimessage.emp-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        } 
        if (filter_var($all['username'], FILTER_VALIDATE_EMAIL)) {
            $email = strtolower(trim($all['username']));
            if(strlen($email) > 45) {
                $valid['type'] = 'fail';
                $valid['code'] = 1051;
                $valid['msg'] = trans('apimessage.req-email2l');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        if (filter_var($all['username'], FILTER_VALIDATE_INT)) {
            $mobile = strtolower(trim($all['username']));
            if(!is_numeric($mobile)){
                $valid['type'] = 'fail';
                $valid['code'] = 1054;
                $valid['msg'] = trans('apimessage.mob-inv');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = trans('apimessage.mob-bet');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
        }

        $username = "";
        if(!empty($email)) {
             $username = $email;
             $status = User::checkEmailIsActive($email);
                    if($status == 2) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = trans('apimessage.frozen');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if($status == 3) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "You have closed your account ; for any further query kindly contact admin@application.com";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(empty($status)) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "Credentials do not match in our record. please try again.";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(!User::checkForgotEmail($email)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = trans('apimessage.email-req-non-or');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
        }
        if(!empty($mobile)) {
            $username = $mobile;
                if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1056;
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
                $status = User::checkMobileIsActive($mobile,$ccode);
                    if($status == 2) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = trans('apimessage.frozen');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if($status == 3) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "You have closed your account ; for any further query kindly contact admin@application.com";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(empty($status)) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "Credentials do not match in our record. please try again.";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(!User::checkForgotMobile($mobile)) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1055;
                        $valid['msg'] = trans('apimessage.mob-req-non-or');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                }
        }
        if(empty($username)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1052;
            $valid['msg'] = trans('apimessage.emp-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
            
        $param = [];
        $pass = "";
        if(!empty($all['password'])) {
            $pass = trim($all['password']);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1071;
            $valid['msg'] = trans('apimessage.pass-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $ntype  = "";
        $nkey  = "";
        if(!empty($all['ntype'])) {
            $ntype = strtolower(trim($all['ntype']));
            if(!is_numeric($ntype)){
                $valid['type'] = 'fail';
                $valid['code'] = 1054;
                $valid['msg'] = 'Use only numeric value. 1-android, 2-ios, 3-web javascript, 4-other';
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(!in_array($ntype,[1,2,3,4])) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = 'Use only numeric value. 1-android, 2-ios, 3-web javascript, 4-other';
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
            if(!empty($all['nkey'])) {
                $nkey = trim($all['nkey']);
            } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1055;
                $valid['msg'] = 'Please provide device notification key. for sending notification.';
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }


        if(!empty($email)) {
            $param = ['email' => $email, 'password' => $pass];
        } else if(!empty($mobile)) {
            $param = ['phone_number' => $mobile,'ccode'=>$ccode, 'password' => $pass];
        } else if(!empty($username)) {
            $param = ['username' => $username, 'password' => $pass];
        }
        if(empty($param)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1057;
            $valid['msg'] = trans('apimessage.user-reqr');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(Auth::attempt($param,1)) {
            $userd = Auth::user();
            $userId = $userd->id;
            $token = $userd->createToken('Access Token');
            $valid['type'] = 'success';
            $valid['code'] = 2005;
            $valid['msg'] = trans('apimessage.loginsucc');
            Log::error($valid['code'].': '.$valid['msg']);
            $imgpic = '';
            if(!empty($userd['pic'])) {
                 $imgpic = s3base('profile').$userd['pic'];
            }
            $blnc =0;
            $twdata =0;
            $twsetting = 0;
            $twsettingof = false;
            if(!empty($twdata)) {
                
            }
            User::login($userd['id']);       // update user to live
            $accreq = 0;
            $accverifystatus = 0;
            if(!empty($accreq)) {
                $accverifystatus = 1;
            }
            $myccode = "";
            if(!empty($userd['ccode'])){
                $myccode = '+'.$userd['ccode'];
            }
            $sharewhere[] = ['referraluserid','=',$userId];
            $scount = DB::table('users')->where($sharewhere)->count();
            //$scount = DB::table('referralshare')->where(['user_id'=>$userd['id']])
            $valid['data'] = [
                'token' =>$token->plainTextToken,
                'fname' =>$userd['fname'],
                'lname' =>$userd['lname'],
                'email' =>$userd['email'],
                'ccode' =>$myccode,
                'mobile' =>$userd['phone_number'],
                //'username' =>$userd['username'],
                'isemailverify' =>$userd['emailverify'],
                'ismobileverify' =>$userd['mobileverify'],
                'profilepic' =>$imgpic,
                'referralcode'=>$userd['referralcode'],
                'amount'=>locoRoundOff($blnc),
                //'pkey'=>$userd['remember_token'],
                // 'istway'=>$twsettingof,
                // 'tway'=>$twsetting,
                //'accverify'=>$accverifystatus,
                'referralcount'=>$scount,
            ];
            return response()->json($valid,200);
       } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1073;
            $valid['msg'] = "Invalid credentials.";
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,401);
       }
    }

    /*
     * Login with OTP
     */
    public function loginwithotp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all();
        $email = "";
        $mobile = "";
        if(empty($all['username'])) {
            $valid['type'] = 'fail';
            $valid['code'] = 1052;
            $valid['msg'] = trans('apimessage.emp-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        } 
        if (filter_var($all['username'], FILTER_VALIDATE_EMAIL)) {
            $email = strtolower(trim($all['username']));
            if(strlen($email) > 45) {
                $valid['type'] = 'fail';
                $valid['code'] = 1051;
                $valid['msg'] = trans('apimessage.req-email2l');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        if (filter_var($all['username'], FILTER_VALIDATE_INT)) {
            $mobile = strtolower(trim($all['username']));
            if(!is_numeric($mobile)){
                $valid['type'] = 'fail';
                $valid['code'] = 1054;
                $valid['msg'] = trans('apimessage.mob-inv');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = trans('apimessage.mob-bet');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
        }

        $username = "";
        if(!empty($email)) {
                $username = $email;
                $status = User::checkEmailIsActive($email);
                    if($status == 2) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = trans('apimessage.frozen');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if($status == 3) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "You have closed your account; for any further query kindly contact admin@application.com";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(empty($status)) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "Credentials do not match in our record. please try again.";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(!User::checkForgotEmail($email)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = trans('apimessage.email-req-non-or');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                $otpcnt = Otpemail::countOTP($email);
                if($otpcnt > 10) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1003;
                        $valid['msg'] = trans('apimessage.otp-max');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                }
                if(Otpemail::generateOTP($email,request()->ip())) {
                        $valid['type'] = 'success';
                        $valid['code'] = 2001;
                        $valid['email'] = $email;
                        $valid['mobile'] = $mobile;
                        $valid['msg'] = trans('apimessage.otp-sent');
                        Log::info($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,200);
                } else {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1004;
                        $valid['msg'] = trans('apimessage.otp-rtry');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                }
        }
        if(!empty($mobile)) {
            $username = $mobile;
                if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1056;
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
                $status = User::checkMobileIsActive($mobile,$ccode);
                    if($status == 2) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = trans('apimessage.frozen');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if($status == 3) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "You have closed your account ; for any further query kindly contact admin@application.com";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(empty($status)) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "Credentials do not match in our record. please try again.";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(!User::checkForgotMobile($mobile)) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1055;
                        $valid['msg'] = trans('apimessage.mob-req-non-or');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                }
                if(empty($mobile)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1013;
                    $valid['msg'] = "Mobile number not exhist.";
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                $otpcnt = Otpmobile::countOTP($mobile);
//                if($otpcnt > 5) {
//                        $valid['type'] = 'fail';
//                        $valid['code'] = 1013;
//                        $valid['msg'] = trans('apimessage.mob-max');
//                        Log::error($valid['code'].': '.$valid['msg']);
//                        return response()->json($valid,400);
//                }
               
                if(Otpmobile::generateOTP($ccode,$mobile,request()->ip())) {
                        $valid['type'] = 'success';
                        $valid['code'] = 2002;
                        $valid['email'] = $email;
                        $valid['mobile'] = $ccode.$mobile;
                        $valid['msg'] = trans('apimessage.mob-otp-sent');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,200);
                } else {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1014;
                        $valid['msg'] = trans('apimessage.mob-try');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                }
        }
        if(empty($username)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1052;
            $valid['msg'] = trans('apimessage.emp-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
       
    }

    /*
     * Verify and Logged in
     */
    public function verifyloginwithotp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all();
        $email = "";
        $mobile = "";
        if(empty($all['username'])) {
            $valid['type'] = 'fail';
            $valid['code'] = 1052;
            $valid['msg'] = trans('apimessage.emp-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        } 
        if (filter_var($all['username'], FILTER_VALIDATE_EMAIL)) {
            $email = strtolower(trim($all['username']));
            if(strlen($email) > 45) {
                $valid['type'] = 'fail';
                $valid['code'] = 1051;
                $valid['msg'] = trans('apimessage.req-email2l');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        if (filter_var($all['username'], FILTER_VALIDATE_INT)) {
            $mobile = strtolower(trim($all['username']));
            if(!is_numeric($mobile)){
                $valid['type'] = 'fail';
                $valid['code'] = 1054;
                $valid['msg'] = trans('apimessage.mob-inv');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = trans('apimessage.mob-bet');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
            }
        }

        $username = "";
        if(!empty($email)) {
             $username = $email;
             $status = User::checkEmailIsActive($email);
                    if($status == 2) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = trans('apimessage.frozen');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if($status == 3) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "You have closed your account ; for any further query kindly contact admin@application.com";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(empty($status)) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "Credentials do not match in our record. please try again.";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(!User::checkForgotEmail($email)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1055;
                    $valid['msg'] = trans('apimessage.email-req-non-or');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                $otp = "";
                if(!empty($all['otp'])) {
                    $otp = strtolower(trim($all['otp']));
                }
                if(empty($otp)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1023;
                    $valid['msg'] = trans('apimessage.otp-req');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                if(strlen($otp) > 6 || strlen($otp) < 6) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1024;
                    $valid['msg'] = trans('apimessage.otp-len');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                $otpcnt = Otpemail::getEmailOtp($email,$otp,1,$this->bypass);
                if($otpcnt) {
                    $param = ['email' => $email];
                    $userd = User::getUserId($param);
                    if($userd) {
                        $token = $userd->createToken('Access Token')->accessToken;
                        $valid['type'] = 'success';
                        $valid['code'] = 2011;
                        $valid['msg'] = trans('apimessage.signsucc');
                        Log::error($valid['code'].': '.$valid['msg']);
                        $imgpic = '';
                        if(!empty($userd['pic'])) {
                                $imgpic = s3base('profile').$userd['pic'];
                        }
                        $myccode = "";
                        if(!empty($userd['ccode'])){
                            $myccode = '+'.$userd['ccode'];
                        }
                        $blnc = 0;
                        $valid['data'] = [
                            'token' =>$token,
                            'fname' =>ucfirst($userd['fname']),
                            'lname' =>ucfirst($userd['lname']),
                            'email' =>$userd['email'],
                            'mobile'=>$userd['phone_number'],
                            'ccode' =>$myccode,
                            // 'username' =>$userd['username'],
                            'isemailverify' =>$userd['emailverify'],
                            'ismobileverify' =>$userd['mobileverify'],
                            'profilepic' =>$imgpic,
                            'referralcode'=>$userd['referralcode'],
                            //'pkey'=>$userd['remember_token'],
                            'amount'=>$blnc,
                        ];
                        return response()->json($valid,200);
                    } else {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1063;
                        $valid['msg'] = trans('apimessage.signtry');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                    }
                }else {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1035;
                    $valid['msg'] = trans('apimessage.otp-inv');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                
                }
           
               
        }
        if(!empty($mobile)) {
            $username = $mobile;
                if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1056;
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
                $status = User::checkMobileIsActive($mobile,$ccode);
                    if($status == 2) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = trans('apimessage.frozen');
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if($status == 3) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "You have closed your account ; for any further query kindly contact admin@application.com";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(empty($status)) {
                     $valid['type'] = 'fail';
                     $valid['code'] = 1073;
                     $valid['msg'] = "Credentials do not match in our record. please try again.";
                     Log::error($valid['code'].': '.$valid['msg']);
                     return response()->json($valid,400);
                }
                if(!User::checkForgotMobile($mobile)) {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1055;
                        $valid['msg'] = trans('apimessage.mob-req-non-or');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                }
                $otp = "";
                if(!empty($all['otp'])) {
                    $otp = strtolower(trim($all['otp']));
                }
                if(empty($otp)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1033;
                    $valid['msg'] = trans('apimessage.otp-req');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                if(strlen($otp) > 6 || strlen($otp) < 6) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 1034;
                    $valid['msg'] = trans('apimessage.otp-len');
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                $otpcnt = Otpmobile::getCurrentOtp($ccode,$mobile,$otp,1,$this->bypass);
                
                if($otpcnt) {
                    $where[] = ['phone_number','=', $mobile];
                    $where[] = ['ccode','=', $ccode];
                    $userd = User::getUserId($where);
                    if($userd) {
                            $token = $userd->createToken('Access Token')->accessToken;
                            $valid['type'] = 'success';
                            $valid['code'] = 2011;
                            $valid['msg'] = trans('apimessage.signsucc');
                            Log::error($valid['code'].': '.$valid['msg']);
                            $imgpic = '';
                            if(!empty($userd['pic'])) {
                                 $imgpic = s3base('profile').$userd['pic'];
                            }
                            $myccode = "";
                            if(!empty($userd['ccode'])){
                                $myccode = '+'.$userd['ccode'];
                            }
                            $blnc = 0;
                            $valid['data'] = [
                                'token' =>$token,
                                'fname' =>ucfirst($userd['fname']),
                                'lname' =>ucfirst($userd['lname']),
                                'email' =>$userd['email'],
                                'mobile' =>$userd['phone_number'],
                                'ccode' =>$myccode,
                                // 'username' =>$userd['username'],
                                'isemailverify' =>$userd['emailverify'],
                                'ismobileverify' =>$userd['mobileverify'],
                                'profilepic' =>$imgpic,
                                'referralcode'=>$userd['referralcode'],
                                //'pkey'=>$userd['remember_token'],
                                'amount'=>$blnc,
                            ];
                            return response()->json($valid,200);
                        } else {
                            $valid['type'] = 'fail';
                            $valid['code'] = 1063;
                            $valid['msg'] = trans('apimessage.signtry');
                            Log::error($valid['code'].': '.$valid['msg']);
                            return response()->json($valid,400);
                        }
                    }else {
                        $valid['type'] = 'fail';
                        $valid['code'] = 1035;
                        $valid['msg'] = trans('apimessage.otp-inv');
                        Log::error($valid['code'].': '.$valid['msg']);
                        return response()->json($valid,400);
                    
                    }
               
        }
        if(empty($username)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1052;
            $valid['msg'] = trans('apimessage.emp-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
            
        // $param = [];
        // $pass = "";
        // if(!empty($all['password'])) {
        //     $pass = trim($all['password']);
        // } else {
        //     $valid['type'] = 'fail';
        //     $valid['code'] = 1071;
        //     $valid['msg'] = trans('apimessage.pass-req');
        //     Log::error($valid['code'].': '.$valid['msg']);
        //     return response()->json($valid,400);
        // }
        // $ntype  = "";
        // $nkey  = "";
        // if(!empty($all['ntype'])) {
        //     $ntype = strtolower(trim($all['ntype']));
        //     if(!is_numeric($ntype)){
        //         $valid['type'] = 'fail';
        //         $valid['code'] = 1054;
        //         $valid['msg'] = 'Use only numeric value. 1-android, 2-ios, 3-web javascript, 4-other';
        //         Log::error($valid['code'].': '.$valid['msg']);
        //         return response()->json($valid,400);
        //     }
        //     if(!in_array($ntype,[1,2,3,4])) {
        //             $valid['type'] = 'fail';
        //             $valid['code'] = 1055;
        //             $valid['msg'] = 'Use only numeric value. 1-android, 2-ios, 3-web javascript, 4-other';
        //             Log::error($valid['code'].': '.$valid['msg']);
        //             return response()->json($valid,400);
        //     }
        //     if(!empty($all['nkey'])) {
        //         $nkey = trim($all['nkey']);
        //     } else {
        //         $valid['type'] = 'fail';
        //         $valid['code'] = 1055;
        //         $valid['msg'] = 'Please provide device notification key. for sending notification.';
        //         Log::error($valid['code'].': '.$valid['msg']);
        //         return response()->json($valid,400);
        //     }
        // }

        
    }
   
    
    /*
     * Logout password
     */
    public function logout(Request $request) {
        $userId = self::validateToken($request);
        $all = $request->all();
        if(!$userId) {
            $valid['type'] = 'fail';
            $valid['code'] = 1120;
            $valid['msg'] = trans('apimessage.token-exp');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,401);
        }
        $user = User::where('id',$userId)->get()->first();
        if(empty($user)){
            $valid['type'] = 'fail';
            $valid['code'] = 1121;
            $valid['msg'] = trans('apimessage.invalid-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        self::deleteToken($request);
        if(User::logout($userId)) {
            $valid['type'] = 'success';
            $valid['code'] = 2006;
            $valid['msg'] = "User logout successfully";
            Log::info($valid['code'].': '.$valid['msg']);
            return response()->json($valid,200);
        }
    }
    
    /*
     * Request OTP
     * Parameter
     * username = <email>
     * Validating 
     *   Email Format
     */
    public function forgotEmail(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        if(!isset($all['email'])) {
            $valid['type'] = 'fail';
            $valid['code'] = 1080;
            $valid['msg'] = trans('apimessage.req-email');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $email = strtolower(trim($all['email']));
        if(strlen($email) > 45) {
            $valid['type'] = 'fail';
            $valid['code'] = 1081;
            $valid['msg'] = trans('apimessage.req-email2l');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1082;
                $valid['msg'] = trans('apimessage.req-email-inv',['email'=>$all['email']]);//"'".$all['email']."' is invalid Email id";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        $findEml = User::checkForgotEmail($email);
        if(!$findEml) {
            $valid['type'] = 'fail';
            $valid['code'] = 1083;
            $valid['msg'] = 'The email you have entered is not connected to any Loco account. Please enter a different email address.';
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $otpcnt = Otpemail::countOTP($email);
        if($otpcnt > 10) {
                $valid['type'] = 'fail';
                $valid['code'] = 1084;
                $valid['msg'] = trans('apimessage.otp-max');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        if(Otpemail::generateOTP($email,request()->ip(),2)) {
                $valid['type'] = 'success';
                $valid['code'] = 2006;
                $valid['msg'] = trans('apimessage.otp-sent');
                Log::info($valid['code'].': '.$valid['msg']);
                return response()->json($valid,200);
        } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1085;
                $valid['msg'] = trans('apimessage.otp-rtry');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
    }
    
    
    /*
     * Request OTP
     * Parameter
     *   username =  <mobile>
     * Validating 
     *   Mobile Format  
     */
    public function forgotMobile(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        $mobile = "";
        if(!empty($all['mobile'])) {
            $mobile = strtolower(trim($all['mobile']));
        }
        if(empty($mobile)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1090;
            $valid['msg'] = trans('apimessage.mob-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(!is_numeric($mobile)){
            $valid['type'] = 'fail';
            $valid['code'] = 1091;
            $valid['msg'] = trans('apimessage.mob-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($mobile) > 12 || strlen($mobile) < 9) {
                $valid['type'] = 'fail';
                $valid['code'] = 1092;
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
        $findMob = User::checkForgotMobile($mobile);
        //echo $findMob;exit;
        if(!$findMob) {
            $valid['type'] = 'fail';
            $valid['code'] = 1093;
            $valid['msg'] = trans('apimessage.mob-req-non-or');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $otpcnt = Otpmobile::countOTP($mobile);
//        if($otpcnt > 5) {
//                $valid['type'] = 'fail';
//                $valid['code'] = 1094;
//                $valid['msg'] = trans('apimessage.mob-max');
//                Log::error($valid['code'].': '.$valid['msg']);
//                return response()->json($valid,400);
//        }
        if(Otpmobile::generateOTP($ccode,$mobile,request()->ip(),2)) {
                $valid['type'] = 'success';
                $valid['code'] = 2007;
                $valid['msg'] = trans('apimessage.mob-otp-sent');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,200);
        } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1095;
                $valid['msg'] = trans('apimessage.mob-try');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
    }
    
    /*
     * verify OTP
     *  Parameter : 
     *      email, otp
     */
    public function forgotEmailOtp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
        $email = "";
        if(!empty($all['email'])) {
            $email = strtolower(trim($all['email']));
        }
        if(empty($email)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1100;
            $valid['msg'] = trans('apimessage.req-email');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($email) > 45) {
            $valid['type'] = 'fail';
            $valid['code'] = 1101;
            $valid['msg'] = trans('apimessage.req-email2l');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1102;
                $valid['msg'] = trans('apimessage.req-email-inv',['email'=>$all['email']]);
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        $findEml = User::checkEmail($email);
        if(!$findEml) {
            $valid['type'] = 'fail';
            $valid['code'] = 1103;
            $valid['msg'] = trans('apimessage.email-req-non');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $otp = "";
        if(!empty($all['otp'])) {
            $otp = strtolower(trim($all['otp']));
        }
        if(empty($otp)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1104;
            $valid['msg'] = trans('apimessage.otp-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($otp) > 6 || strlen($otp) < 6) {
            $valid['type'] = 'fail';
            $valid['code'] = 1105;
            $valid['msg'] = trans('apimessage.otp-len');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $otpcnt = Otpemail::getEmailOtp($email,$otp,2,$this->bypass);
        if($otpcnt) {
            $param[] = ['email','=', $email];
            $userd = User::getUserId($param);
            if($userd) {
                $token = $userd->createToken('Access Token')->accessToken;
                $valid['type'] = 'success';
                $valid['code'] = 2011;
                $valid['msg'] = trans('apimessage.signsucc');
                Log::error($valid['code'].': '.$valid['msg']);
                $imgpic = '';
                if(!empty($userd['pic'])) {
                     $imgpic = s3base('profile').$userd['pic'];
                }
                $myccode = "";
                if(!empty($userd['ccode'])){
                    $myccode = '+'.$userd['ccode'];
                }
                $blnc = 0;
                $valid['data'] = [
                    'token' =>$token,
                    'fname' =>ucfirst($userd['fname']),
                    'lname' =>ucfirst($userd['lname']),
                    'email' =>$userd['email'],
                    'mobile'=>$userd['phone_number'],
                    'ccode' =>$myccode,
                    // 'username' =>$userd['username'],
                    'isemailverify' =>$userd['emailverify'],
                    'ismobileverify' =>$userd['mobileverify'],
                    'profilepic' =>$imgpic,
                    'referralcode'=>$userd['referralcode'],
                    //'pkey'=>$userd['remember_token'],
                    'amount'=>$blnc,
                ];
                return response()->json($valid,200);
            } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1063;
                $valid['msg'] = trans('apimessage.signtry');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1107;
            $valid['msg'] = trans('apimessage.otp-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
    }
    /*
     * verify OTP
     *  Parameter : 
     *      mobile, otp
     */
    public function forgotMobileOtp(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $all = $request->all(); 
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
            $valid['code'] = 1111;
            $valid['msg'] = trans('apimessage.mob-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(!is_numeric($mobile)){
            $valid['type'] = 'fail';
            $valid['code'] = 1112;
            $valid['msg'] = trans('apimessage.mob-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($mobile) > 12 || strlen($mobile) < 9) {
            $valid['type'] = 'fail';
            $valid['code'] = 1113;
            $valid['msg'] = trans('apimessage.mob-bet');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $findMob = User::checkMobile($mobile);
        if(!$findMob) {
            $valid['type'] = 'fail';
            $valid['code'] = 1114;
            $valid['msg'] = trans('apimessage.mob-req-non');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(empty($otp)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1115;
            $valid['msg'] = trans('apimessage.otp-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($otp) > 6 || strlen($otp) < 6) {
            $valid['type'] = 'fail';
            $valid['code'] = 1116;
            $valid['msg'] = trans('apimessage.otp-len');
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
        $otpcnt = Otpmobile::getCurrentOtp($ccode,$mobile,$otp,2,$this->bypass);
        if($otpcnt) {
            $param[] = ['phone_number','=', $mobile];
            $param[] = ['ccode','=', $ccode]; //= [,'ccode'=>$ccode];
            $userd = User::getUserId($param);
            if($userd) {
                $token = $userd->createToken('Access Token')->accessToken;
                $valid['type'] = 'success';
                $valid['code'] = 2011;
                $valid['msg'] = trans('apimessage.signsucc');
                Log::error($valid['code'].': '.$valid['msg']);
                $imgpic = '';
                if(!empty($userd['pic'])) {
                     $imgpic = s3base('profile').$userd['pic'];
                }
                $myccode = "";
                if(!empty($userd['ccode'])){
                    $myccode = '+'.$userd['ccode'];
                }
                $blnc = 0;
                $valid['data'] = [
                    'token' =>$token,
                    'fname' =>ucfirst($userd['fname']),
                    'lname' =>ucfirst($userd['lname']),
                    'email' =>$userd['email'],
                    'mobile'=>$userd['phone_number'],
                    'ccode' =>$myccode,
                    // 'username' =>$userd['username'],
                    'isemailverify' =>$userd['emailverify'],
                    'ismobileverify' =>$userd['mobileverify'],
                    'profilepic' =>$imgpic,
                    'referralcode'=>$userd['referralcode'],
                    //'pkey'=>$userd['remember_token'],
                    'amount'=>$blnc,
                ];
                return response()->json($valid,200);
            } else {
                $valid['type'] = 'fail';
                $valid['code'] = 1063;
                $valid['msg'] = trans('apimessage.signtry');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }

        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1118;
            $valid['msg'] = trans('apimessage.otp-inv');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
    }
    
    public function resetPass(Request $request) {
        $userId = self::validateToken($request);
        $all = $request->all();
        if(!$userId) {
            $valid['type'] = 'fail';
            $valid['code'] = 1120;
            $valid['msg'] = trans('apimessage.token-exp');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,401);
        }
        $user = User::where('id',$userId)->get()->first();
        if(empty($user)){
            $valid['type'] = 'fail';
            $valid['code'] = 1121;
            $valid['msg'] = trans('apimessage.invalid-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if($user->status > 1) {
            $valid['type'] = 'fail';
            $valid['code'] = 1204;
            $valid['msg'] = trans('apimessage.acc-block-freez');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $pass = "";
        if(!empty($all['newpassword'])) {
            $pass = trim($all['newpassword']);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1122;
            $valid['msg'] = trans('apimessage.pass-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($pass) < 8 && strlen($pass) > 16) {
                $valid['type'] = 'fail';
                $valid['code'] = 1123;
                $valid['msg'] = trans('apimessage.pass-max');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        $cpass = "";
        if(!empty($all['cpassword'])) {
            $cpass = trim($all['cpassword']);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1124;
            $valid['msg'] = trans('apimessage.pass-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($cpass) < 8 && strlen($cpass) > 16) {
                $valid['type'] = 'fail';
                $valid['code'] = 1125;
                $valid['msg'] = trans('apimessage.pass-max');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        if($pass != $cpass) {
                $valid['type'] = 'fail';
                $valid['code'] = 1126;
                $valid['msg'] = trans('apimessage.pass-mismatch');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        $data = ['password' => Hash::make($pass)];
        if($user->update($data)) {
            $valid['type'] = 'success';
            $valid['code'] = 2010;
            $valid['msg'] = trans('apimessage.pass-updated');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,200);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1127;
            $valid['msg'] = trans('apimessage.signtry');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
    }
    
    public function twSetting(Request $request) {
        $userId = self::validateToken($request);
        $all = $request->all();
        if(!$userId) {
            $valid['type'] = 'fail';
            $valid['code'] = 1120;
            $valid['msg'] = trans('apimessage.token-exp');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,401);
        }
        $user = User::where('id',$userId)->get()->first();
        if(empty($user)){
            $valid['type'] = 'fail';
            $valid['code'] = 1121;
            $valid['msg'] = trans('apimessage.invalid-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if($user->status > 1) {
            $valid['type'] = 'fail';
            $valid['code'] = 1204;
            $valid['msg'] = trans('apimessage.acc-block-freez');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $insertVal = [];
        $isenable = "";
        if(!empty($all['isenable'])) {
            $isenable = trim($all['isenable']);
        }
        if(!in_array($isenable,[1,2])) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter isenable : 1 - enable, 2 - disable";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
        }
        $insertVal['twtype'] = $isenable;
        $stype = "";
        if(!empty($all['stype'])) {
            $stype = trim($all['stype']);
            if(!in_array($stype,[1,2,3])) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter stype : 1 - email, 2 - mobile or 3 for pin";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        if($isenable == 1) {
            if(!in_array($stype,[1,2,3])) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter stype : 1 - email, 2 - mobile or 3 for pin";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            $insertVal['twmethod'] = $stype;
        }
        $pin = "";
        if($stype == 3) {
            if(!empty($all['pin'])) {
                $pin = trim($all['pin']);
                if(!is_numeric($pin)) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 2010;
                    $valid['msg'] = "Please Enter 4 digit pin only.";
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                if(strlen($pin) != 4) {
                    $valid['type'] = 'fail';
                    $valid['code'] = 2010;
                    $valid['msg'] = "Please Enter 4 digit pin only.";
                    Log::error($valid['code'].': '.$valid['msg']);
                    return response()->json($valid,400);
                }
                $insertVal['mpin'] = $pin;
            } else {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter pin, 4 digit pin only.";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        
        $valid['type'] = 'fail';
        $valid['code'] = 1127;
        $valid['msg'] = trans('apimessage.signtry');
        Log::error($valid['code'].': '.$valid['msg']);
        return response()->json($valid,400);
    }
    
    public function settingOtp(Request $request) {
        $userId = self::validateToken($request);
        $all = $request->all();
        if(!$userId) {
            $valid['type'] = 'fail';
            $valid['code'] = 1120;
            $valid['msg'] = trans('apimessage.token-exp');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,401);
        }
        $user = User::where('id',$userId)->get()->first();
        
        if(empty($user)){
            $valid['type'] = 'fail';
            $valid['code'] = 1121;
            $valid['msg'] = trans('apimessage.invalid-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if($user->status > 1) {
            $valid['type'] = 'fail';
            $valid['code'] = 1204;
            $valid['msg'] = trans('apimessage.acc-block-freez');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $stype = "";
        if(!empty($all['stype'])) {
            $stype = trim($all['stype']);
            if(!in_array($stype,[1,2,3])) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter : 1 - email, 2 - mobile or 3 for pin";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        $pin = "";
        if($stype == 3) {
            $pin = trim($all['pin']);
            if(!is_numeric($pin)) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter 4 digit pin only.";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(strlen($pin) != 4) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter 4 digit pin only.";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
       
            $valid['type'] = 'fail';
            $valid['code'] = 2010;
            $valid['msg'] = "Setting must be enabled. Please enable setting.";
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        
    }
    
    public function settingOtpVerify(Request $request) {
        $userId = self::validateToken($request);
        $all = $request->all();
        if(!$userId) {
            $valid['type'] = 'fail';
            $valid['code'] = 1120;
            $valid['msg'] = trans('apimessage.token-exp');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,401);
        }
        $user = User::where('id',$userId)->get()->first();
        if(empty($user)){
            $valid['type'] = 'fail';
            $valid['code'] = 1121;
            $valid['msg'] = trans('apimessage.invalid-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if($user->status > 1){
            $valid['type'] = 'fail';
            $valid['code'] = 1204;
            $valid['msg'] = trans('apimessage.acc-block-freez');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $stype = "";
        if(!empty($all['stype'])) {
            $stype = trim($all['stype']);
            if(!in_array($stype,[1,2,3])) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter : 1 - email, 2 - mobile or 3 for pin";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        $pin = "";
        if($stype == 3) {
            $pin = trim($all['pin']);
            if(!is_numeric($pin)) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter 4 digit pin only.";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(strlen($pin) != 4) {
                $valid['type'] = 'fail';
                $valid['code'] = 2010;
                $valid['msg'] = "Please Enter 4 digit pin only.";
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        } else {
            $otp = "";
            if(!empty($all['otp'])) {
                $otp = strtolower(trim($all['otp']));
            }
            if(empty($otp)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1023;
                $valid['msg'] = trans('apimessage.otp-req');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
            if(strlen($otp) > 6 || strlen($otp) < 6) {
                $valid['type'] = 'fail';
                $valid['code'] = 1024;
                $valid['msg'] = trans('apimessage.otp-len');
                Log::error($valid['code'].': '.$valid['msg']);
                return response()->json($valid,400);
            }
        }
        
        
            $valid['type'] = 'fail';
            $valid['code'] = 2010;
            $valid['msg'] = "Setting must be enabled. Please enable setting.";
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        
    }
    
    // Mpin check
    public function settingMpinVerify(Request $request) {
        $valid = ['type'=>'fail','msg'=>'','data'=>[]];
        $userId = self::validateToken($request);
        $all = $request->all();
        if(!$userId) {
            $valid['type'] = 'fail';
            $valid['code'] = 1120;
            $valid['msg'] = trans('apimessage.token-exp');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,401);
        }
        $user = User::where('id',$userId)->get()->first();
        if(empty($user)){
            $valid['type'] = 'fail';
            $valid['code'] = 1121;
            $valid['msg'] = trans('apimessage.invalid-user');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if($user->status > 1){
            $valid['type'] = 'fail';
            $valid['code'] = 1204;
            $valid['msg'] = trans('apimessage.acc-block-freez');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        } 
        $email = "";
        if(!empty($all['email'])) {
            $email = strtolower(trim($all['email']));
        }
        if(empty($email)) {
            $valid['type'] = 'fail';
            $valid['code'] = 1020;
            $valid['msg'] = trans('apimessage.req-email');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($email) > 45) {
            $valid['type'] = 'fail';
            $valid['code'] = 1021;
            $valid['msg'] = trans('apimessage.req-email2l');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid['type'] = 'fail';
                $valid['code'] = 1022;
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
            $valid['code'] = 1023;
            $valid['msg'] = trans('apimessage.otp-req');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        if(strlen($otp) > 4|| strlen($otp) < 4) {
            $valid['type'] = 'fail';
            $valid['code'] = 1024;
            $valid['msg'] = "Please Enter 4 digit pin only.";
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,400);
        }
        $otpcnt = Otpemail::getEmailOtp($email,$otp,1,$this->bypass);
        if($otpcnt) {
            $valid['type'] = 'success';
            $valid['code'] = 2003;
            $valid['msg'] = trans('apimessage.otp-suc');
            Log::error($valid['code'].': '.$valid['msg']);
            return response()->json($valid,200);
        } else {
            $valid['type'] = 'fail';
            $valid['code'] = 1025;
            $valid['msg'] = trans('apimessage.otp-inv');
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
    
    private function deleteToken(Request $request) {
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
            $e = DB::table('oauth_access_tokens')->where('id', $user_token)->delete();
            if(!empty($e)) {
                return true;
            } else {
                return false;
            }
        } catch (OAuthServerException $e) {
            return $isvalid;
        }
    }

    private function validateHeader($headers) {
        $myheader = ['x-loco-app-ver','x-loco-api-ver','x-loco-ip','x-loco-ua','x-loco-info'];
        $isvalid = true;
        foreach($myheader as $h) {
            if(empty($headers[$h])) {
                $isvalid = false;
            }
        }
        return $isvalid;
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
