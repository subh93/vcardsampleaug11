<?php

namespace App\Helpers;

use Session;
use Config;
use RedisManager;
use Illuminate\Support\Facades\Auth;
use App\CompanyManagerMapping;
use App\Models\Company;
use App\Models\Permission;
use App\Models\ProfileGroup;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Common
{

    public static function apiCall($apiUrl,$method='get',$data='')
    {
        $headers = [
            'x-loco-app-ver' => '3',
            'x-loco-api-ver' => '3',
            'x-loco-ip' => '3',
            'x-loco-ua' => 'audio/L24',
            'x-loco-info' => 'wqwer',
            'accept' => 'application/json'
        ];
        
        if($method === 'get'){
            $response = Http::withHeaders($headers)->get($apiUrl,$data);
        }

        if($method === 'post'){
            $response = Http::withHeaders($headers)->post($apiUrl,$data);
        }
       
       return $response;
    }

    public static function profile()
    {
       $user = Auth::user();
       $groupId = ProfileGroup::where('user_id',$user->id)->pluck('profile_name','id');
       return $groupId;
    }
    public static function profileGroup($id)
    {
        $array = explode(",", $id);
        $val = [1];
        $company = Company::whereIn('status',$val)->whereIn('id',$array)->pluck('name');
        return $company;
    }

    public static function uploadImage($name, $image)
    {
        $company_slug = Str::slug(filter_var($name, FILTER_SANITIZE_STRING), '-');
        $imageName = $company_slug . '/img/company/' . time() . '.' . $image->extension();
        // $s3path = $image->storeAs('locomedia', $imageName, 's3');
        $s3path = $image->storeAs('public/locomedia/', $imageName);
        if (!empty($s3path)) {
            return $imageName;
        } else {
            return "Something wrong please refresh your page and try again";
        }
    }

    public static function uploadDocument($name, $doc)
    {
        $company_slug = Str::slug(filter_var($name, FILTER_SANITIZE_STRING), '-');
        $docName = $company_slug . '/doc/company/' . time() . '.' . $doc->extension();
        // $s3path = $doc->storeAs('locomedia', $docName, 's3');
        $s3path = $doc->storeAs('public/locomedia/', $docName);
        if (!empty($s3path)) {
            return $docName;
        } else {
            return "Something wrong please refresh your page and try again";
        }
    }

    public static function getCompany($id)
    {
        $company = Company::where('id', $id)->select(['logo', 'name'])->first();
        return $company;
    }

    public static function getRealIp()
    {
        // Get real visitor IP behind CloudFlare network
        if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        }
        $client = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote = $_SERVER['REMOTE_ADDR'];
        if (filter_var($client, FILTER_VALIDATE_IP)) {
            $ip = $client;
        } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
            $ip = $forward;
        } else {
            $ip = $remote;
        }
        return $ip;
    }

    public static function getUserAgent()
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? "";
    }

    public static function getuserCompany()
    {
        $cid = "";
        $userGroup          = Config::get('project.user_group');
        if (Auth::user()->group_id == $userGroup['Manager'] || Auth::user()->group_id == $userGroup['Client']) {
            $userID = Auth::user()->id;
            $CompanyId = CompanyManagerMapping::companyslug($userID);
            if (!empty($CompanyId)) {
                $cid = '/company/' . $CompanyId->slug;
            }
        } elseif (Auth::user()->group_id == $userGroup['Super Admin']) {
            $CompanyId = Company::select('slug')->where('status', 1)->get()->first();
            if (!empty($CompanyId)) {
                $cid = '/company/' . $CompanyId->slug;
            }
        }
        return $cid;
    }

    public static function getClientCompanyDetails($user_id)
    {
        $company_data = [];
        $company_id = CompanyManagerMapping::getFirstCompany($user_id);
        if (!empty($company_id)) {
            $company_data = Company::getCompanyDetails($company_id);
        }
        return $company_data;
    }

    public static function getClientBrandDetails($user_id, $req_brand_id = "")
    {
        $brand_id = '';
        if (empty($req_brand_id) && !empty(Session::get('loginUserInfo')) && !empty(Session::get('loginUserInfo')->brand_id) && !empty(Session::get('loginUserInfo')->user_id) && Session::get('loginUserInfo')->user_id == $user_id) {
            return base64_encode(Session::get('loginUserInfo')->brand_id);
        }
        $company_id = CompanyManagerMapping::getFirstCompany($user_id);
        if (!empty($company_id)) {
            if (!empty($req_brand_id)) {
                $brand_id = Brand::select(['id'])->where('company_id', $company_id);
                $brand_id = $brand_id->where('id', $req_brand_id);
                $brand_id = $brand_id->first();
            } else {
                $brand_id = Brand::select(['id'])->where('company_id', $company_id)->first();
            }
            if (!empty($brand_id->id)) {
                $brand_id = $brand_id->id;
            }
        }
        if (!empty($brand_id)) {
            return base64_encode($brand_id);
        } else {
            return '';
        }
    }

    public static function checkAccessPermission($controller, $action)
    {
        $check = true;
        $user = auth()->user();
        if (!auth()->user()) {
            return $check;
        }
        $user_permission = $user->getPermissionsViaRoles()->pluck('controller', 'action');
        if (empty($user_permission)) {
            return $check;
        }
        if ($user_permission[$action] == $controller) {
            $check =  true;
        }
        return $check;
    }

    public static function format_phone($number, $initial, $length)
    {
        $initial_phone = str_replace([' ', '-', '+', '(', ')'], '', $number);
        $phone_no = substr($initial_phone, -$length);
        if (!empty($initial)) {
            return $initial . ' ' . chunk_split($phone_no, 5, ' ');
        } else {
            return chunk_split($initial . $phone_no, 4, ' ');
        }
    }

    public static function slugify($text)
    {
        // replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);

        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        // trim
        $text = trim($text, '-');

        // remove duplicate -
        $text = preg_replace('~-+~', '-', $text);

        // lowercase
        $text = strtolower($text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }

    public static function updateQrCode($brand_id, $store_code, $qr_image, $text)
    {
        $store_code = str_replace('/', '-', $store_code);
        $folder_path = public_path('img/qrcode/' . Auth::user()->id);
        $font_path = public_path('fonts/roboto/Roboto-Bold.ttf');
        if (!file_exists($folder_path)) {
            mkdir($folder_path, 0777, true);
        }
        $brand    = filter_var($brand_id, FILTER_VALIDATE_INT);
        $brand_data = Brand::select('background_image', 'imageScaledHeight', 'imageScaledWidth', 'imageScaledScaledX', 'imageScaledScaledY')->where('id', $brand)->first();
        $qr = imagecreatefrompng('data:image/png;base64,' . base64_encode($qr_image));
        if (!empty($brand_data) && !empty($brand_data->background_image) && file_exists(public_path('img/qrcode/' . $brand_data->background_image))) {
            // Create image instances
            $back_image_url = public_path('img/qrcode/' . $brand_data->background_image);
            $ext_array = explode('.', $back_image_url);
            if (end($ext_array) == 'png') {
                $background = imagecreatefrompng($back_image_url);
            } elseif (end($ext_array) == 'jpg' || end($ext_array) == 'jpeg') {
                $background = imagecreatefromjpeg($back_image_url);
            }
            // Copy and merge
            // imagecopymerge($background, $qr, $qr_x_postion_on_newimage_from_left, $qr_y_postion_on_newimage_from_top, $bkgrnd_x_postion_on_newimage_from_left, $bkgrnd_y_postion_on_newimage_from_top, $qr_image_height, $qr_image_width, $qr_visibility);
            imagecopymerge($background, $qr, !empty($brand_data->imageScaledScaledX) ? $brand_data->imageScaledScaledX : 0, !empty($brand_data->imageScaledScaledY) ? $brand_data->imageScaledScaledY : 0, 0, 0, !empty($brand_data->imageScaledHeight) ? $brand_data->imageScaledHeight : 200, !empty($brand_data->imageScaledHeight) ? $brand_data->imageScaledHeight : 200, 100);
            $color = imagecolorallocate($background, 0, 0, 0);
            if ($brand_id == config('constants.carandbike_brand_id')) {
                $color = imagecolorallocate($background, 243, 237, 36);
            } elseif ($brand_id == config('constants.pathkind_brand_id')) {
                $color = imagecolorallocate($background, 8, 67, 104);
            }
            $fontSize = 20;
            $x_center_multiple = 15;
            if (strlen($text) > 25 && strlen($text) < 35) {
                $fontSize = 15;
                $x_center_multiple = 10;
            } elseif (strlen($text) > 35) {
                $fontSize = 12;
                $x_center_multiple = 7;
            }
            $textx = (!empty($brand_data->imageScaledScaledX) ? $brand_data->imageScaledScaledX : 0) + (((!empty($brand_data->imageScaledHeight) ? $brand_data->imageScaledHeight : 200) - (strlen($text) * $x_center_multiple)) / 2);
            $texty = (!empty($brand_data->imageScaledScaledY) ? $brand_data->imageScaledScaledY : 0) + (!empty($brand_data->imageScaledHeight) ? $brand_data->imageScaledHeight : 200) + 40;
            if ($brand_id == config('constants.electricone_brand_id')) {
                $fontSize = 48;
                $x_center_multiple = 1;
                $textx = (!empty($brand_data->imageScaledScaledX) ? $brand_data->imageScaledScaledX : 0);
                $texty = (!empty($brand_data->imageScaledScaledY) ? $brand_data->imageScaledScaledY : 0) + (!empty($brand_data->imageScaledHeight) ? $brand_data->imageScaledHeight : 200) + 100;
            } elseif ($brand_id == config('constants.pathkind_brand_id')) {
                $font_path = public_path('fonts/roboto/Myriad-Pro-Bold.ttf');
                $fontSize = 15;
                $x_center_multiple = 10;
                if (strlen($text) > 26 && strlen($text) < 35) {
                    $fontSize = 12;
                    $x_center_multiple = 7;
                } elseif (strlen($text) > 35) {
                    $fontSize = 10;
                    $x_center_multiple = 5;
                }
                $textx = (!empty($brand_data->imageScaledScaledX) ? $brand_data->imageScaledScaledX : 0) + (((!empty($brand_data->imageScaledHeight) ? $brand_data->imageScaledHeight : 200) - (strlen($text) * $x_center_multiple)) / 2);
                $texty = 120;
            }
            imagettftext($background, $fontSize, 0, $textx, $texty, $color, public_path('fonts/roboto/Roboto-Bold.ttf'), $text);
            // Output and free from memory
            //   header('Content-Type: image/png');
            imagepng($background, public_path('img/qrcode/' . Auth::user()->id . '/' . $store_code . '_QRCode.png'));
            return 'img/qrcode/' . Auth::user()->id . '/' . $store_code . '_QRCode.png';
        } else {
            //      header('Content-Type: image/png');
            imagepng($qr, public_path('img/qrcode/' . Auth::user()->id . '/' . $store_code . '_QRCode.png'));
            return 'img/qrcode/' . Auth::user()->id . '/' . $store_code . '_QRCode.png';
        }
    }

    public static function InsertQrCode($ins, $background_image, $qr_image)
    {
        $image_name = time() . '.png';
        $qr = imagecreatefrompng('data:image/png;base64,' . base64_encode($qr_image));
        if (!empty($ins) && !empty($background_image) && file_exists(public_path('img/qrcode/' . $background_image))) {
            // Create image instances
            $back_image_url = public_path('img/qrcode/' . $background_image);
            $ext_array = explode('.', $back_image_url);
            if (end($ext_array) == 'png') {
                $background = imagecreatefrompng($back_image_url);
            } elseif (end($ext_array) == 'jpg' || end($ext_array) == 'jpeg') {
                $background = imagecreatefromjpeg($back_image_url);
            }
            // Copy and merge
            // imagecopymerge($background, $qr, $qr_x_postion_on_newimage_from_left, $qr_y_postion_on_newimage_from_top, $bkgrnd_x_postion_on_newimage_from_left, $bkgrnd_y_postion_on_newimage_from_top, $qr_image_height, $qr_image_width, $qr_visibility);
            imagecopymerge($background, $qr, !empty($ins['imageScaledScaledX']) ? $ins['imageScaledScaledX'] : 0, !empty($ins['imageScaledScaledY']) ? $ins['imageScaledScaledY'] : 0, 0, 0, !empty($ins['imageScaledHeight']) ? $ins['imageScaledHeight'] : 200, !empty($ins['imageScaledHeight']) ? $ins['imageScaledHeight'] : 200, 100);
            //            $color = imagecolorallocate($background, 0, 0, 0);
            //            $fontSize = 20;
            //            $x_center_multiple = 15;
            //            $text = "{Dealer Name}";
            //            if(strlen($text) > 25 && strlen($text) < 35){
            //                $fontSize = 15;
            //                $x_center_multiple = 10;
            //            } elseif(strlen($text) > 35) {
            //                $fontSize = 12;
            //                $x_center_multiple = 7;
            //            }
            //            $textx = (!empty($ins['imageScaledScaledX'])?$ins['imageScaledScaledX']:0)+ (((!empty($ins['imageScaledHeight'])?$ins['imageScaledHeight']:200) - (strlen($text)*$x_center_multiple))/2);
            //            $texty = (!empty($ins['imageScaledScaledY'])?$ins['imageScaledScaledY']:0) + (!empty($ins['imageScaledHeight'])?$ins['imageScaledHeight']:200) + 40;
            //            imagettftext($background, $fontSize, 0, $textx, $texty, $color, public_path('fonts/roboto/Roboto-Bold.ttf'),$text);
            // Output and free from memory
            //           header('Content-Type: image/png');
            imagepng($background, public_path('img/qrcode/' . $image_name));
            return $image_name;
        }
    }

    public static function userDetailById($id)
    {
        $user = "";

        $user = User::select('name')->where('id', $id)->first();

        if (!empty($user)) {
            $user = $user->name;
        }

        return $user;
    }

    public static function calculateTimelineInMilliseconds($followupTime, $followupUnit)
    {
        // Define a mapping for units to seconds
        $unitToSeconds = [
            'minute' => 60,
            'hour' => 3600,
            'day' => 86400,
            'week' => 604800,
        ];

        // Convert $followupUnit to lowercase
        $lowercaseUnit = strtolower($followupUnit);

        // Check if the lowercase unit is a valid key in $unitToSeconds
        if (array_key_exists($lowercaseUnit, $unitToSeconds)) {
            // Calculate the timeline duration in seconds
            $timelineInSeconds = $followupTime * $unitToSeconds[$lowercaseUnit];

            // Convert the timeline duration to milliseconds
            return $timelineInSeconds * 1000;
        } else {
            // Handle the case where $followupUnit is not a valid unit
            return 0; // or throw an exception or handle it differently based on your requirements
        }
    }

    public static function fromRadis()
    {
        $enableRadis = false;
        $useRadis       = Config::get('services')['useradis'];
        if ($useRadis) {        //check if radis used or not
            try {
                RedisManager::connection('default')->connect();
                // Log::info('radis-connection-success: connected');
                $enableRadis = true;
            } catch (\Exception $ex) {
                $enableRadis = false;
                // Log::error('radis-connection-fail: '.$ex->getMessage());
            }
        } else {
            $enableRadis = false;
            // Log::alert('radis-desabled: enable from .env file if neccessary');
        }
        return $enableRadis;
    }


    public static function getRestrictedIps()
    {
        $restrictedIps = [];
        $select = IpBlockList::select('ip_address')->where('status', 2)->get()->toArray();
        if (!empty($select)) {
            $restrictedIps = array_column($select, 'ip_address');
        }
        return $restrictedIps;
    }

    public static function setPermissionRedis($key, $value)
    {
        if (self::fromRadis()) {
            $key = $key;
            $data = $value;
            RedisManager::set($key, $data);
        }
    }

    public static function getPermissionRedis($key)
    {

        if (self::fromRadis()) {    //check if radis used or not
            $data =  RedisManager::get($key);
            return $data;
        }
    }

    public static function getAllowedIps()
    {
        $responseD = [];
        $select = IpBlockList::select('ip_address')->where('status', 1)->get()->toArray();
        if (!empty($select)) {
            $responseD = array_column($select, 'ip_address');
        }
        return $responseD;
    }

    public static function IpBlockListDownload($datas)
    {
        $currDateTime = new \DateTime();
        $dateTime = $currDateTime->format('Y-m-d-H-i-s');
        $exportObj = new IpBlockListExport();
        $headings = $exportObj->headings();
        $filename = "IpBlockList-";
        $filename .= $dateTime . ".csv";
        if (!empty($headings) && !empty($datas)) {
            if (ob_get_level()) {
                ob_end_clean();
            }
            $generate = [];
            header("Content-type: text/csv");
            header("Content-Disposition: attachment; filename=" . $filename);
            header("Pragma: no-cache");
            header("Expires: 0");
            $file = fopen('php://output', 'w');
            flush();
            foreach ($headings as $key => $col) {
                $csvArry[] = ucfirst($col);
            }
            $generate[] = $csvArry;
            $i = 1;

            foreach ($datas as $data) {
                $csvArry = [];
                $csvArry = $exportObj->map($data);
                $generate[] = $csvArry;
                //                dd($generate);exit;
                $i++;
            }
            foreach ($generate as $i => $row) {
                fputcsv($file, $row);
                if ($i % 100 == 0) {
                    flush(); // Attempt to flush output to the browser every 100 lines.
                }
            }
            fclose($file);
            exit();
        }
    }

    public static function isValidUrl($data)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $data,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);
        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        return $statusCode;
    }
}
