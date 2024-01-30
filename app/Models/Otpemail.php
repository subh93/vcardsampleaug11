<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Otpemail extends Model {
    protected $table    = 'otpemails';
    protected $primaryKey   = 'id';
    protected $fillable = ['user_id','email','emlotp','emldate','status','attempt','ip','ua','otptype'];
    
    public static function scopeList($query,$norec=10){
        return $query->paginate($norec);
    } 
    
    public static function scopeSearch($query,$where=[]){
        return $query->where($where);
    }
    
    public static function getOtpEmailList($where=[],$norec=20) {
        
        $users = Otpemail::select( 'email','emlotp','otptype','emldate','status','ip')
        ->where($where)->orderBy('created_at', 'desc')->paginate($norec);
        return $users;
    }
    
    public static function generateOTP($email,$ip,$otptype=1) {
            $emailOTP = mt_rand(100000,999999); 
            $otpemail['email'] = $email;
            $otpemail['emlotp'] = $emailOTP;
            $otpemail['emldate'] = date("Y-m-d H:i:s");
            $otpemail['status'] = 2;
            $otpemail['ip'] = $ip;
            $otpemail['otptype'] = $otptype;
            if(Otpemail::create($otpemail)){
                // $to_name = 'Locowiz User';
                // $to_email = $email;
                // $msg = "Locowiz Here! Never share this code via call or txt.  Only you should enter the code.  BEWARE: If someone asks you for this code, it is a scam. <br/><br/><br/> Code: <b>".$emailOTP.'</b>';
                // $data = ['name'=>$to_name,'email'=>$to_email,'msg'=>$msg,'link'=>''];
                // sendEmail($to_name,$to_email,'Your One Time Security Code',$data,'emails.otp');
                 return true;
            } else {
                return false;
            }
    }
    
    public static function countOTP($email) {
        $dt = date("Y-m-d"); 
        $am=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
        $pm=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['email','=',$email];
        $where[] = ['emldate','>',$am];
        $where[] = ['emldate','<',$pm];
        $otp = Otpemail::where($where)->count();
        return $otp;
    }
    
    
    public static function getEmailOtp($email,$otpUser,$otptype="1",$bypass="") {
        $dt = date("Y-m-d H:i:s"); 
        $dtago = date("Y-m-d H:i:s",strtotime('-20 minutes')); 
        $where[] = ['email','=',$email];
        // $where[] = ['emldate','<',$dt];
        // $where[] = ['emldate','>',$dtago];
        $where[] = ['status','=',2];
        $where[] = ['otptype','=',$otptype];
        $newTime = strtotime('-30 minutes',strtotime(Carbon::now()));
        $am=date('Y-m-d H:i:s');
        $pm=date('Y-m-d H:i:s', $newTime);
        $where[] = ['created_at','<',Carbon::now()];
        
        $otp = Otpemail::where($where)->orderBy('id', 'DESC')->get()->first();
       
        if(!empty($otp)) {
            $at = $otp->attempt+1;
            $data = ['attempt' => $at];
            if($otpUser == $bypass) {   
                $data = ['status' => 1];
                $otp->update($data);
                return true;
            } else if($otpUser == $otp->emlotp) {
                $data = ['status' => 1];
                $otp->update($data);
                return true;
            } else {
                $otp->update($data);
                return false;
            }
        } else {
            return false;
        }
    }
    
    public static function getEmailOtpCount($email) {
        $dt = date("Y-m-d"); 
        $am=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
        $pm=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['email','=',$email];
        $where[] = ['emldate','>',$am];
        $where[] = ['emldate','<',$pm];
        $otp = Otpemail::where($where)->orderBy('id', 'DESC')->get()->first();
        $at = $otp->attempt;
        if(!empty($otp)) {
            if($at == ""){
                $at = 1;
            }
            return $at;
        } else {
            return "";
        }
    }
    
    public static function checkEmailVerified($email) {
        $dt = date("Y-m-d"); 
        $where[] = ['email','=',$email];
        $am=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
        $pm=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['emldate','>',$am];
        $where[] = ['emldate','<',$pm];
        $where[] = ['status','=',1];
        $otp = Otpemail::where($where)->orderBy('id', 'DESC')->get()->first();
        
        if(!empty($otp)) {
            return true;
        } else {
            return false;
        }
    }
    
    public static function getEmailOtpDetail($email) {
        $dt = date("Y-m-d"); 
        $am=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
        $pm=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['email','=',$email];
        $where[] = ['emldate','>',$am];
        $where[] = ['emldate','<',$pm];
        $otp = Otpemail::where($where)->orderBy('id', 'DESC')->get()->first();
        return $otp;
    }
    
     public static function getEmailUserId($email) {
        $dt = date("Y-m-d"); 
        $am=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 12:00 AM"));
        $pm=date('Y-m-d H:i:s',strtotime(date("Y-m-d")." 11:59 PM"));
        $where[] = ['email','=',$email];
        $where[] = ['emldate','>',$am];
        $where[] = ['emldate','<',$pm];
        $otp = Otpemail::where($where)->orderBy('id', 'DESC')->get()->first();
        if(!empty($otp)) {
            return $otp->user_id;
        } else {
            return "";
        }
    }
    
    
    
    
}
