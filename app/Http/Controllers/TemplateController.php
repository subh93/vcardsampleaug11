<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\CompanyAssignUser;
use App\Models\Desigination;
use App\Models\Home;
use App\Models\Menu;
use App\Models\ProfileGroup;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateController extends Controller
{


    public function save(Request $request)
    {
        $user = Auth::user()->id;
        $profile_id = session('group_id');
        $value = $request->template;
        $temp = Template::select('id')->where('user_id', $user)->where('profile_id', $profile_id)->where('template', $value)->first();
        if (!empty($temp)) {
            Template::where('id', $temp->id)->update([
                'template' => $value,
            ]);
            ProfileGroup::where('id', $profile_id)->update([
                'temp_id'=> $temp->id
            
            ]);
        } else {
            $template = Template::create([
                'user_id' => $user,
                'profile_id' => $profile_id,
                'template' => $value,
            ]);
            Setting::create([
                'user_id' => $user,
                'profile_group_id' => $profile_id,
                'temp_id' => $template->id,
            ]);
            ProfileGroup::where('id', $profile_id)->update([
                'temp_id'=> $template->id
            
            ]);
        }

        return response()->json(['success']);
    }

    public function index(Request $request)
    {

        return view('profile.temp');
    }
}
