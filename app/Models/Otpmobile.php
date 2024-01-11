<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Otpmobile extends Model {
    protected $table    = 'otpmobiles';
    protected $primaryKey   = 'id';
    protected $fillable = ['mobile','mobileotp','mobiledate','status','ip','otptype','ccode'];
    
    public static function scopeList($query,$norec=10){
        return $query->paginate($norec);
    } 
    
    public static function scopeSearch($query,$where=[]){
        return $query->where($where);
    }
    
    public static function getOtpMobileList($where=[],$norec=20) {
        $users = Otpmobile::select('mobile','mobileotp','mobiledate','ip','otptype','status')
        ->where($where)->orderBy('created_at', 'desc')->paginate($norec);
        return $users;
    }
    public static function generateOTP($ccode,$mobile,$ip,$otptype=1) {
            $mobileOTP = mt_rand(200000,999999);
            $otpmobile['ccode'] = $ccode;
            $otpmobile['mobile'] = $mobile;
            $otpmobile['mobileotp'] = $mobileOTP;
            $otpmobile['mobiledate'] = date("Y-m-d H:i:s"); 
            $otpmobile['status'] = 2;
            $otpmobile['ip'] = $ip;
            $otpmobile['otptype'] = $otptype;
            $text = "JADE Here! Never share this code via call or txt.  Only you should enter the code.  BEWARE: If someone asks you for this code, it is a scam.  Code: ".$mobileOTP;
            $sendingMobile = '+'.$ccode.$mobile;
            // sendMessage($text,$sendingMobile);
            if(Otpmobile::create($otpmobile)) {
                return true;
            } else {
                return false;
            }
    }
    
    public static function countOTP($mobile) {
        $am=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
        $pm=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['mobile','=',$mobile];
        $where[] = ['created_at','>',$am];
        $where[] = ['created_at','<',$pm];
        $otp = Otpmobile::where($where)->count();
        return $otp;
    }
    
    public static function getCurrentOtp($ccode,$mobile,$sotp,$otpType="1",$bypass=""){
        $where[] = ['ccode','=',$ccode];
        $where[] = ['mobile','=',$mobile];
        $where[] = ['status','=',2];
        $where[] = ['otptype','=',$otpType];
        $newTime = strtotime('-30 minutes',strtotime(Carbon::now()));
        $am=date('Y-m-d H:i:s');
        $pm=date('Y-m-d H:i:s', $newTime);
        $where[] = ['created_at','<',Carbon::now()];

        //echo $pm=date('Y-m-d H:i:s', $newTime).'------'.Carbon::now();
        // $where[] = ['created_at','>',$pm];
        //print_r($where);
        //echo Otpmobile::where($where)->orderBy('id', 'DESC')->toSql();exit;

        $otp = Otpmobile::where($where)->orderBy('id', 'DESC')->get()->first();
        if($otp) {
            if($sotp == $bypass) {
                $data = ['status' => 1];
                $otp->update($data);
                return true;
            } else if($sotp == $otp->mobileotp) {
                $data = ['status' => 1];
                $otp->update($data);
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    
    public static function checkMobileVerified($mobile,$ccode="") {
 //       $newTime = strtotime('-1 minutes');
//        $am=date('Y-m-d H:i:s');//date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
//        $pm=date('Y-m-d H:i:s', $newTime);//date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['mobile','=',$mobile];
        $am=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
        $pm=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['mobile','=',$mobile];
        $where[] = ['created_at','>',$am];
        $where[] = ['created_at','<',$pm];
        $where[] = ['status','=',1];
        if(!empty($ccode)) {
            $where[] = ['ccode','=',$ccode];
        }
        $otp = Otpmobile::where($where)->orderBy('id', 'DESC')->get()->first();
        if(!empty($otp)) {
            return true;
        } else {
              return false;
        }
    }
    
    public static function sendSMS($mobile,$msg) {
        $d = request()->getHttpHost();
        if($d == 'www.google.in') {
            $url =  '='.$mobile.'&message='.$msg.'&sender=AdoEIN&route=4';
            $response  = Http::get($url);
        }
    }
    
}
