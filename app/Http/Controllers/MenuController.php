<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\CompanyAssignUser;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;
use App\Models\ProfileGroup;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MenuController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $where = [];
        $user = Auth::user();

        $company = CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();

        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }

        if (!empty($request->id)) {
            $group_id = ProfileGroup::select('id','temp_id')->where('id', $request->id)->where('user_id', $user->id)->first();
            $group = $group_id->id;
            $group_name = $group_id->name;
            session(['group_id' => $group, 'group_name' => $group_name]);
        } else {
            $id = session('group_id');
            $group_id = ProfileGroup::select('id','temp_id')->where('id', $id)->where('user_id', $user->id)->first();
        }
        if (empty($group_id)) {
            Auth::logout();
            return redirect('login');
        }
      
        if (!empty($group_id)) {
            $where[] = ['profile_group_id', '=', $group_id->id];
            $where[] = ['user_id', '=', $user->id];
            $where[] = ['temp_id', '=', $group_id->temp_id];
            $menus = Menu::where($where)->paginate(); 
        } else {
            return redirect('backend/dashboard')->with('error', 'Create Profile first');
        }

        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.create');
    }


    public function store(Request $request)
    {
        $user = Auth::user();
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        $sessionName = session('group_id');
        $group_id = ProfileGroup::select('id','temp_id')->where('id', $sessionName)->where('user_id', $user->id)->first();
        $validated = $request->validate([
            'name' => 'required',
            'module' => 'required',
            'status' => 'required',
        ]);
        $data['menu_name'] = $validated['name'];
        $data['user_id']   = auth()->user()->id;
        $data['module']    = $validated['module'];
        $data['menu_slug'] = Common::slugify($validated['module']);
        $data['status'] = $validated['status'];
        $data['company_id'] = $company->company_id;
        $data['profile_group_id'] = $group_id->id;
        $data['temp_id'] = $group_id->temp_id;

        $exist = Menu::where(['user_id' => auth()->user()->id, 'profile_group_id' => $group_id->id,'temp_id' => $group_id->temp_id, 'module' => $validated['module']])->first();
        if (!empty($exist)) {
            return redirect()->back()->with('error', 'Module allready in use.');
        } else {
            $menu = Menu::where(['user_id' => auth()->user()->id, 'profile_group_id' => $group_id->id, 'temp_id' => $group_id->temp_id])->first();
            
            $menu = Menu::create($data);
        }
        if (!empty($menu)) {
            return redirect()->route('menu.index')->with('success', 'Menu Created Successfully');
        } else {
            return redirect()->route('menu.index')->with('error', 'Error occure try again later');
        }
    }


    public function show(Permission $permission)
    {
        return view('permissions.show', compact('permission'));
    }


    public function edit($id)
    {
        $menus = menu::find($id);
        return view('menu.edit', compact('menus'));
    }


    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        $validated = $request->validate([
            'name' => 'required',
            'module' => 'required',
            'status' => 'required',
        ]);
        $data['menu_name'] = $validated['name'];
        $data['user_id']   = $user->id;
        $data['menu_slug'] = Common::slugify($validated['name']);
        $data['module']    = $validated['module'];
        $data['status']    = $validated['status'];
        $data['company_id'] = $company->company_id;
        // $exist = Menu::where('id', '!=', $id)->where(['user_id' => $user->id, 'module' => $validated['module']])->first();
        // if (!empty($exist)) {
        //     return redirect()->back()->with('error', 'Module allready in use.');
        // } else {
            $menu = Menu::find($id);
            $menu->update($data);
        // }
        return redirect()->route('menu.index')->with('success', 'menu updated successfully.');
    }
}
