<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\CompanyAssignUser;
use App\Models\Menu;
use App\Models\ProfileGroup;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AboutController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::user();
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
        $id = session('group_id');
        $group_id = ProfileGroup::select('id', 'temp_id')->where('id', $id)->where('user_id', $user->id)->first();
        $menu = Menu::where('user_id', $user->id)->where('profile_group_id', $id)->where('temp_id', $group_id->temp_id)->first();
        $temp = Template::select('template')->where('id', $group_id->temp_id)->first();
        if ($temp->template !== 'basic') {
            if (empty($menu)) {
                return redirect()->route('profile.index');
            }
        }
       
        $about = About::select('about')->where('user_id', $user->id)->where('profile_group_id', $group_id->id)->where('temp_id', $group_id->temp_id)->first();

        return view('profile.about', compact('about', 'user'));
    }
    public function update(Request $request)
    {
        $visibility = 1;
        $user = Auth::user()->id;
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user)->first();
        $sessionName = session('group_id');
        $group_id = ProfileGroup::select('id', 'temp_id')->where('id', $sessionName)->first();
        $temp = Template::select('template')->where('id', $group_id->temp_id)->first();
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }

        $about = About::select('id', 'temp_id')->where('user_id', $user)->where('profile_group_id', $group_id->id)->where('temp_id', $group_id->temp_id)->first();
        $validate = $request->validate([
            'description' => 'required|string|max:500',
        ]);

        if (!empty($about)) {
            $update_about = About::where('id', $about->id)->update([
                'about' => $validate['description']
            ]);
        } else {
            $update_about = About::create([
                'about' => $validate['description'],
                'user_id' => $user,
                'company_id' => $company->company_id,
                'profile_group_id' => $group_id->id,
                'visibility' => $visibility,
                'temp_id' => $group_id->temp_id,
            ]);
            if ($temp->template == 'basic') {
                Menu::create([
                    'user_id' => $user,
                    'company_id' => $company->company_id,
                    'profile_group_id' => $group_id->id,
                    'temp_id' => $group_id->temp_id,
                    'menu_name' => 'About',
                    'menu_slug' => 'about',
                    'module' => 'About',
                    'status' => '1'
                ]);
            }
        }
        if ($update_about) {
            return redirect()->back()->with('success', 'About Updated Successfully');
        }
    }

    public function storeSetting(Request $request)
    {
        if (!empty($request->value)) {
            About::where('id', $request->id)->update(['visibility' => $request->value]);
        }
    }
}
