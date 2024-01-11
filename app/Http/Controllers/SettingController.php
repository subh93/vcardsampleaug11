<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Brand;
use App\Models\Client;
use App\Models\CompanyAssignUser;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\Home;
use App\Models\ProfileGroup;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SettingController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::user()->id;

        $company = CompanyAssignUser::where('user_id', $user)->select('company_id')->first();

        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }

        $groupId = (!empty($request->id)) ? ProfileGroup::where('id', $request->id)->where('user_id', $user)->select('id','temp_id')->first() : null;
        if (!empty($groupId)) {
            $group = $groupId->id;
            $group_name = $groupId->name;
            session(['group_id' => $group, 'group_name' => $group_name]);
        }
        if (empty($groupId)) {
            $groupId = ProfileGroup::where('user_id', $user)->where('id', session('group_id'))->select('id','temp_id')->first();
        }
        if (empty($groupId)) {
            Auth::logout();
            return redirect('login');
        }
        if (!empty($groupId)) {
            $about = About::where('user_id', $user)->where('profile_group_id', $groupId->id)->where('temp_id', $groupId->temp_id)->first();
            $home = Home::where('user_id', $user)->where('profile_group_id', $groupId->id)->where('temp_id', $groupId->temp_id)->first();
            $gallery = Gallery::where('user_id', $user)->where('profile_group_id', $groupId->id)->where('temp_id', $groupId->temp_id)->get();
            $clients = Client::where('user_id', $user)->where('profile_group_id', $groupId->id)->where('temp_id', $groupId->temp_id)->get();
            $services = Service::where('user_id', $user)->where('profile_group_id', $groupId->id)->where('temp_id', $groupId->temp_id)->get();
            $document = Document::where('user_id', $user)->where('profile_group_id', $groupId->id)->where('temp_id', $groupId->temp_id)->get();
            $visible = Setting::where('user_id', $user)->where('profile_group_id', $groupId->id)->where('temp_id', $groupId->temp_id)->first();
            $user = User::where('id', $user)->first();
        } else {
            return redirect('backend/dashboard')->with('error', 'Create Profile first');
        }
        $media_base_url = config('constants.media_base_url');

        return view('setting', compact('about', 'home', 'gallery', 'clients', 'services', 'document', 'media_base_url', 'user', 'visible'));
    }

    public function storeSetting(Request $request)
    {
        $user_id  = Auth::user()->id;
        $company  = CompanyAssignUser::select('company_id')->where('user_id', $user_id)->first();
        $company_id = $company->company_id;
        $sessionName = session('group_id');
        $group_id = ProfileGroup::where('id', $sessionName)->where('user_id', $user_id)->first();
        $profileGroup_id = $group_id->id;
        $name = $request->name;
        $value = $request->value;
        $setting = Setting::updateOrCreate(['user_id' => $user_id, 'profile_group_id' => $profileGroup_id, 'temp_id' => $group_id->temp_id], [
            'user_id' => $user_id,
            'company_id' => $company_id,
            'profile_group_id' => $profileGroup_id,
            'temp_id' => $group_id->temp_id,
            $name => $value,
        ]);
        if ($setting) {
            return 'true';
        } else {
            return 'false';
        }
    }
}
