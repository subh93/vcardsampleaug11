<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use HasRoles;
    use SoftDeletes;
    // use HasProfilePhoto;
    // use HasTeams;
    // use TwoFactorAuthenticatable;
    use \Astrotomic\Translatable\Translatable;


    public $translatedAttributes = ['name', 'contact_person','user_id', 'name','designation','image','address', 'address2', 'city', 'state', 'country', 'landmark', 'locality', 'slug'];

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    public static function sluggy($title, $separator = '-') {
        $flip = $separator == '-' ? '_' : '-';
        $title = preg_replace('!['.preg_quote($flip).']+!u', $separator, $title);
        $title = str_replace('@', $separator.'at'.$separator, $title);
        $title = preg_replace('![^'.preg_quote($separator).'\pL\pN\s]+!u', '', mb_strtolower($title));
        $title = preg_replace('!['.preg_quote($separator).'\s]+!u', $separator, $title);
        return trim($title, $separator);
    }

    public static function checkEmail($param) {
        $otp = User::where('email',$param)->get()->first();
        if(!empty($otp)) {
            return true;
        } else {
            return false;
        }
    }

    public static function checkEmailIsActive($param) {
        $otp = User::select('status')->where('email',$param)->get()->first();
        if(!empty($otp)) {
            return $otp->status;
        } else {
            return "";
        }
    }
    public static function checkUsernameIsActive($param) {
        $otp = User::select('status')->where('username',$param)->get()->first();
        if(!empty($otp)) {
            return $otp->status;
        } else {
            return "";
        }
    }
    public static function checkMobileIsActive($param,$code='') {
        $where[] = ['phone_number','=',$param];
        if(!empty($code)){
            $where[] = ['ccode','=',$code];
        }
        $otp = User::select('status')->where($where)->get()->first();
        if(!empty($otp)) {
            return $otp->status;
        } else {
            return "";
        }
    }

    public static function checkForgotEmail($userkey) {
        $where[] = ['email','=',$userkey];
        $where[] = ['status','=',1];
        $otp = User::select('emailverify')->where($where)->get()->first();
        if(!empty($otp)) {
            if($otp->emailverify) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public static function checkIsUserExhist($userkey) {
        $e = User::where('username',$userkey)->get()->first();
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }

    public static function checkMobile($userkey,$code='') {
        $where[] = ['phone_number','=',$userkey];
        $where[] = ['mobileverify','=',1];
        $e = User::where($where)->get()->first();
        //P($userkey);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }

    public static function checkUsernameVerified($userkey) {
        $where[] = ['username','=',$userkey];
        $where[] = ['status','=',1];
        $e = User::select('mobileverify','emailverify')->where($where)->get()->first();
        if(!empty($e)) {
            if(empty($e->mobileverify) && empty($e->emailverify)) {
                return false;
            } else if(!$e->mobileverify && !$e->emailverify) {
                return false;
            } else {
                return true;
            }
        } else {
            return false;
        }
    }

    public static function checkForgotMobile($mobile,$code='') {
        $where[] = ['phone_number','=',$mobile];
        $where[] = ['status','=',1];
        $e = User::select('mobileverify',)->where($where)->get()->first();
        if(!empty($e)) {
            if($e->mobileverify) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public static function login($userId) {
        $e = DB::table('users')->where('id',$userId)->update(['livestatus'=>1]);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }
    public static function setTokenExpireInHour($token) {
        $e = DB::table('oauth_access_tokens')
                        ->where('id',$token->token->id)
                        ->update(['expires_at'=>Carbon::now()->addHours(1)]);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }

    public static function updateMobile($userId,$mobile,$ccode) {
        $e = DB::table('users')
                        ->where('id',$userId)
                        ->update(['phone_number'=>$mobile,'ccwithmobile'=>$ccode.$mobile,'mobileverify'=>true]);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }
    public static function updateProfile($userId,$parameters) {
        $e = DB::table('users')
                        ->where('id',$userId)
                        ->update($parameters);
        if(!empty($e)) {
            return $e;
        } else {
            return false;
        }
    }


    public static function updateEmail($userId,$email) {
        $e = DB::table('users')
                        ->where('id',$userId)
                        ->update(['email'=>$email,'emailverify'=>true]);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }

    public static function getUserIdFromRef($rcode) {
        //$e = User::where('referralcode',$rcode)->get()->first();
        $e = DB::table('users')->select('id')->where('referralcode',$rcode)->get()->first();
        if(!empty($e)) {
            return $e->id;
        }
        return '';
    }

    public static function checkEmailIsThere($userId) {
        $e = User::select('email')->where('id',$userId)->get()->first();
        if(!empty($e->email)) {
            return true;
        } else {
            return false;
        }
    }
    public static function checkMobileIsThere($userId) {
        $e = User::select('phone_number')->where('id',$userId)->get()->first();
        if(!empty($e->mobile)) {
            return true;
        } else {
            return false;
        }
    }

    public static function getUserId($credentials) {
        $userId = User::select('id')->where($credentials)->get()->first();
        if(!empty( $userId )) {
            return  $userId ;
        } else {
            return '';
        }
    }

    public static function closeAccount($userId) {
        $e = DB::table('users')->where('id',$userId)->update(['status'=>3]);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }

    public static function deactivate($userId) {
        $e = DB::table('users')->where('id',$userId)->update(['status'=>1]);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }

    public static function blocked($userId) {
        $e = DB::table('users')->where('id',$userId)->update(['status'=>2]);
        if(!empty($e)) {
            return true;
        } else {
            return false;
        }
    }

   
}
