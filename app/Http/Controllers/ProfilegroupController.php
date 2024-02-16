<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\Menu;
use App\Models\ProfileGroup;
use App\Models\Setting;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilegroupController extends Controller
{

    public function index(Request $request)
    {

        $key = ['id', 'profile_name', 'company_id', 'default','default_profile','status','temp_id','profile_slug','hostname','brand_id'];
        $user = Auth::user();
        $where = $data = [];
        if (!empty($request['name'])) {
            $where[] = ['profile_name', 'like', '%' . $request['name'] . '%'];
        }
       
        $company =  CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        if(auth()->user()->hasRole('Super Admin')) {

            $data = ProfileGroup::select($key)->where($where)->paginate(12);
           
        }else{
        if (empty($company)) {

            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
        $data = ProfileGroup::select($key)->where('user_id', $user->id)->where($where)->paginate(12);
        
    }
        return view('profileGroup.index', compact('data', 'user'));
    }

    public function create()
    {
        $user = auth()->user()->id;
        $comp = CompanyAssignUser::where('user_id', $user)->pluck('company_id');
        $company = Company::whereIn('id', $comp)->get();

        return view('profileGroup.create', compact('company'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'profile_name' => 'required|string|max:100|regex:/^[A-Za-z\s_-]+$/',
            'company_id' => 'required',
            'status' => 'required',
            'template' => 'required'
        ]);
        $string = implode(', ', $request->company_id);
        $validate['company_id'] = $string;
        $user = auth()->user()->id;
        $validate['user_id'] = $user;
        $validate['default'] = '0';
        $data = ProfileGroup::create($validate);
        
        $temp = Template::create([
            'user_id' => $user,
            'profile_id' => $data->id,
            'template' => $request->template,
        ]);
        Setting::create([
            'user_id' => $user,
            'profile_group_id' => $data->id,
            'temp_id' => $temp->id,
        ]);
        $existingProfile = ProfileGroup::where('profile_slug', auth()->user()->slug)->first();
        if ($existingProfile) {
            $newSlug = auth()->user()->slug.'-'.$data->id;
        } else {
            $newSlug = auth()->user()->slug;
        }
        ProfileGroup::where('id',$data->id)->update([
            'temp_id' => $temp->id,
            'profile_slug' => $newSlug
        ]);
        

        return redirect()->route('profile-group.index');
    }

    public function edit($id)
    {
        $data = ProfileGroup::find($id);
        $user = auth()->user()->id;
        $comp = CompanyAssignUser::where('user_id', $user)->pluck('company_id');
        $company = Company::whereIn('id', $comp)->get();
        return view('profileGroup.edit', compact('data', 'company'));
    }
    public function update(Request $request, $id)
    {
        $validate = $request->validate([
            'profile_name' => 'required|string|max:100|regex:/^[A-Za-z\s_-]+$/',
            'company_id' => 'required',
            'status' => 'nullable'
        ]);
        $string = implode(', ', $request->company_id);
        $validate['company_id'] = $string;
        $data = ProfileGroup::find($id);
        $data->update($validate);
        return redirect()->route('profile-group.index')
            ->with('success', 'Profile group updated successfully');
    }

    public function show($id)
    {
    }

    public function destroy($id)
    {
        $data = ProfileGroup::find($id);
        $data->delete();
        $sessionName = session('group_id');
        if (is_array($sessionName)) {
            $sessionName = array_filter($sessionName, function ($key) use ($id) {
                return $key != $id;
            });

            if (session('group_id') == $id) {
                session()->forget('group_id');
                if (count($sessionName) > 0) {
                    session(['group_id' => Key($sessionName)]);
                }
            }
            session(['group_id' => $sessionName]);
        }
        return redirect()->route('profile-group.index')
            ->with('success', 'Profile group deleted successfully');
    }

    // public function temp(Request $request)
    // {
    //     $data = ProfileGroup::find($request->id);
    //     $data->update([
    //         'template' => $request->template
    //     ]);
    //     return response()->json(['success']);
    // }
}
