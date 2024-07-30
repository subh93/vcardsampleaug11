<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Country;
use App\Models\About;
use App\Models\Activity;
use App\Models\Client;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\Desigination;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\Home;
use App\Models\Menu;
use App\Models\ProfileGroup;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vcard;
use App\Models\State;
use App\Models\Template;
use Faker\Extension\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class VcardController extends Controller
{

    public function index(Request $request, $slug)
    {

        $whereSlug[] = ['profile_slug', '=', $slug];
        $profilegrp = ProfileGroup::select('id', 'profile_slug', 'user_id', 'brand_id', 'hostname')->where($whereSlug)->get()->first();
        if (empty($profilegrp)) {
            abort(404);
        }
        $groupid = $profilegrp->id;
        $user_id = $profilegrp->user_id;
        $host = $profilegrp->hostname;
        $user_2 = User::join('user_translations', 'user_translations.user_id', '=', 'users.id')
            ->where(['users.id' => $user_id, 'user_translations.user_id' => $user_id])->first();
        if (empty($user_2)) {
            abort(404);
        }
        $sessionName = $groupid;
        $val = 1;
        $group_id = ProfileGroup::where('id', $sessionName)->where('user_id', $profilegrp->user_id)->where('status', $val)->first();
        $brand = $profilegrp->brand_id;
       
        if (!empty($group_id)) {
            $imgs       = Gallery::where(['user_id' => $profilegrp->user_id, 'profile_group_id' => $sessionName, 'temp_id' => $group_id->temp_id])->get();
            $home       = Home::where(['user_id' => $profilegrp->user_id, 'profile_group_id' => $sessionName])->first();
            if(empty($group_id->brand_id)){
                $services = "";
                $errorMessage = "";
                $categories = "";
            $services   = Service::where(['user_id' => $profilegrp->user_id, 'profile_group_id' => $sessionName,'temp_id' => $group_id->temp_id])->get();

            }else{
            $services = "";
            $errorMessage = "";
            $categories = "";
            // $apiUrl = 'https://control.locowiz.com/api/get/service/categories/'.$profilegrp->brand_id;
                $api = 'get/service/categories/'.$profilegrp->brand_id;
                $method = 'get';
                $baseurl = config('project.url.servicelist');
                $apiUrl = $baseurl.$api;
                $response = Common::apiCall($apiUrl,$method);
                // $response = Http::get($apiUrl);
                $res = $response->json();
                if ($response->status() == 200) {
                    $res = $response->json();
                    if (($res['msg_type'] === 'success') && $res['total_count'] >0 ){
                        $categories = $res['data']['category'];
                    } else {
                        $errorMessage = 'Data not found';
                    }
                } 
            }
           
            $clients    = Client::where(['user_id' => $profilegrp->user_id, 'profile_group_id' => $sessionName, 'temp_id' => $group_id->temp_id])->get();
            $about      = About::where(['user_id' => $profilegrp->user_id, 'profile_group_id' => $sessionName, 'temp_id' => $group_id->temp_id])->first();
            $visibility = Setting::where(['user_id' => $profilegrp->user_id, 'profile_group_id' => $sessionName])->first();
            $documents  = Document::where(['user_id' => $profilegrp->user_id, 'profile_group_id' => $sessionName, 'temp_id' => $group_id->temp_id])->get();
            $media_base_url = config('constants.media_base_url');
            $menus          = Menu::where('user_id', $profilegrp->user_id)->where('status', 1)->where('profile_group_id', $sessionName)->where('temp_id', $group_id->temp_id)->get();
            $desigination = Desigination::where('group_id', $sessionName)->where('user_id', $profilegrp->user_id)->first();
            $val = 1;
            $string = explode(',', $group_id->company_id);
            $comps = Company::whereIn('id', $string)->where('status', $val)->get();
        } else {
            abort(404);
        }
        //log activity
        $profile = $group_id->profile_name;
        if (empty($request->preview)) {
            $agent = $request->header('user-agent');
            $clientIpAddress = $request->ip();
            $activity = Activity::create([
                'user_id' => $profilegrp->user_id,
                'profile_name' => $profile,

                'user_agent' => $agent,
                'user_ip_address' => $clientIpAddress,
            ]);
        }
        $temp = Template::where('id', $group_id->temp_id)->first();
        if ($temp->template === 'basic') {
            return view('template.basic', compact('media_base_url', 'comps', 'imgs', 'user_2', 'home', 'services', 'clients', 'visibility', 'about', 'documents', 'menus', 'desigination', 'profile', 'user_id', 'groupid', 'categories', 'host','errorMessage',));
        }
        if ($temp->template === 'customized-field') {
            return view('template.customized', compact('media_base_url', 'comps', 'imgs', 'user_2', 'home', 'services', 'clients', 'visibility', 'about', 'documents', 'menus', 'desigination', 'profile', 'user_id', 'groupid', 'categories', 'host','errorMessage','brand'));
        }

        if ($temp->template === 'create-template') {
            return view('template.createtemplate', compact('media_base_url', 'comps', 'imgs', 'user_2', 'home', 'services', 'clients', 'visibility', 'about', 'documents', 'menus', 'desigination', 'profile', 'user_id', 'groupid', 'categories', 'host','errorMessage','brand'));
        }
    }
    // public function default(Request $request, $id, $name)
    // {
    //     $user_name  = $name;
    //     $user_id = $id;
    //     $user = User::join('user_translations', 'user_translations.user_id', '=', 'users.id')
    //         ->where(['users.id' => $id, 'user_translations.slug' => $user_name, 'user_translations.user_id' => $user_id])->first();

    //     if (empty($user)) {
    //         abort(404);
    //     }
    //     $companyusermapping = CompanyAssignUser::select('company_id')->where('user_id', $id)->get();
    //     if (!empty($companyusermapping)) {
    //         $companyIds = $companyusermapping->pluck('company_id')->toArray();
    //         $comps = Company::whereIn('id', $companyIds)->where('status', 1)->get();
    //         if (!empty($comps)) {
    //             $imgs       = Gallery::whereIn('company_id', $companyIds)->where('user_id', $user->user_id)->get();
    //             $home       = Home::where(['user_id' => $user->user_id, 'company_id' => $companyIds])->first();
    //             $services   = Service::whereIn('company_id', $companyIds)->where('user_id', $user->user_id)->get();
    //             $clients    = Client::whereIn('company_id', $companyIds)->where('user_id', $user->user_id)->get();
    //             $about      = About::where(['user_id' => $user->user_id, 'company_id' => $companyIds])->first();
    //             $visibility = Setting::where(['user_id' => $user->user_id, 'company_id' => $companyIds])->first();
    //             $documents  = Document::whereIn('company_id', $companyIds)->where('user_id', $user->user_id)->get();
    //             $media_base_url = config('constants.media_base_url');
    //             $menus          = Menu::where('user_id', $user->user_id)->where('status', 1)->orderBy('created_at', 'DESC')->get();
    //         } else {
    //             abort(404);
    //         }
    //     }
    //     return view('vcard.person', compact('media_base_url', 'comps', 'imgs', 'user', 'home', 'services', 'clients', 'visibility', 'about', 'documents', 'menus'));
    // }

    public function store(Request $request)
    {
        $company = session('selected_company');
        $validated = $request->validate([
            'name' => 'required|string',
            'user' => 'required',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
            'profile' => 'required'
        ]);
        $card =  Vcard::create([
            'name' => $validated['name'],
            'user_id' => $validated['user'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'company_id' => $company,
            'profile_name' => $validated['profile'],
        ]);

        if ($card) {
            return response()->json(['status' => 200]);
        }

        // $str = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">';
        // $str .= '<html xmlns="http://www.w3.org/1999/xhtml">';
        // $str .= '<body marginwidth="0" marginheight="0" style="margin-top: 0; margin-bottom: 0; padding-top: 0; padding-bottom: 0; width: 100%; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;" offset="0" topmargin="0" leftmargin="0">';
        // $str .= "<h4>Dear " . $mailData['vcardemail'] . "</h4><br>";
        // $str .= "<p>Please have a look on the below data:</p>";
        // $str .= "<ul>";
        // $str .= "<li>User Name: " . $mailData['name'] ?? "" . "</li>";
        // $str .= "<li>User Email: " . $mailData['email'] ?? "" . "</li>";
        // $str .= "<li>Subject: " . $mailData['subject'] ?? "" . "</li>";
        // $str .= "<li>Subject: " . $mailData['message'] ?? "" . "</li>";
        // $str .= "</ul><br><br>";
        // $str .= "<p>Thanks</p>";
        // $str .= "</body>";
        // $str .= "</html>";
        // $message = $str;
        // $to = 'chandan@gmail.com';
        // $subject = $request->subject;
        // $from_email = 'fdf@gmail.com';

        // $userData=[
        //     'to'         =>$to,
        //     'subject'    =>$subject,
        //     'from_email' =>$from_email
        // ];

        // $maildata['message']=$message;

        // \Mail::send('emails.notification', $maildata, function ($message) use ($userData) {
        //     $message->to($userData['to']);
        //     $message->subject($userData['subject'])
        //     ->from($userData['from_email']);
        // });

    }

    public function getstates(Request $request)
    {
        if ($request->has('countryName')) {
            $cname = $request->input('countryName');
            $country = DB::table('countries')->where('name', $cname)->first();

            if ($country) {
                $countryId = $country->id;

                $states = DB::table('states')->where('country_id', $countryId)->get();

                $stateNames = $states->pluck('name');
            }
        }
        return response()->json(['stateNames' => $stateNames]);
    }
}
