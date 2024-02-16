<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Profile;
use App\Models\ProfileGroup;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserTranslation;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Hash;
use Illuminate\Support\Arr;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    use ValidatesRequests;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(404, "You don't have persmission");
        }
        $data = User::orderBy('id', 'DESC')->paginate(10);
        return view('users.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (auth()->user()->hasRole('Super Admin')) {
            $roles = Role::pluck('name', 'name')->all();
        } else {
            $roles = Role::where('createdby_userid', auth()->user()->id)->pluck('name', 'name')->all();
        }
        if (empty($roles)) {
            abort(404);
        }

        $apiUrl = 'https://app.nowtestme.com/api/brand-list';
        $response = Http::get($apiUrl)->json();
        $brands = $response['data'];
        
        return view('users.create', compact('roles','brands'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        $input['slug']     = Common::slugify($input['name']);
        $input['created_by'] = auth()->user()->id;
        $input['updated_by'] = auth()->user()->id;
        if (auth()->user()->hasRole('Agent')) {
            $input['agent_id'] = auth()->user()->id;
        }
        $user = User::create($input);
        $user->assignRole($request->input('roles'));
        $all_permissions = $user->getAllPermissions()->pluck('name')->toArray();
        $user->givePermissionTo($all_permissions);

        $val = 1;
        $group = ProfileGroup::create([
            'profile_name' => 'Default',
            'user_id' => $user->id,
            'default_profile' => $val,
            'status' => $val,
            'brand_id' => $input['brand'],
        ]);

        $temp = Template::create([
            'user_id' => $user->id,
            'profile_id' => $group->id,
            'template' => 'basic',
        ]);
        $existingProfile = ProfileGroup::where('profile_slug', $user->slug)->first();
        if ($existingProfile) {
            $newSlug = $user->slug . '-' . $group->id;
        } else {
            $newSlug = $user->slug;
        }
        ProfileGroup::where('id', $group->id)->update([
            'temp_id' => $temp->id,
            'profile_slug' => $newSlug
        ]);
        return redirect()->route('users.index')
            ->with('success', 'User created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (auth()->user()->hasRole('Super Admin')) {
            $user = User::find($id);
        } else {
            $user = User::where('users.created_by', auth()->user()->id)->find($id);
        }
        if (empty($user)) {
            abort(404);
        }
        $all_permissions = $user->getAllPermissions()->pluck('name')->toArray();
        $user_permissions = $user->getDirectPermissions()->pluck('name')->toArray();
        $role_permissions = $user->getPermissionsViaRoles()->pluck('name')->toArray();
        return view('users.show', compact('user', 'all_permissions', 'user_permissions', 'role_permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (auth()->user()->hasRole('Super Admin')) {
            $user = User::find($id);
            $roles = Role::pluck('name', 'name')->all();
        }
        if (empty($user)) {
            abort(404);
        }
        $userRole = $user->roles->pluck('name', 'name')->all();
        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();
        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = Arr::except($input, array('password'));
        }

        if (auth()->user()->hasRole('Super Admin')) {
            $user = User::find($id);
        } else {
            $user = User::where('users.created_by', auth()->user()->id)->find($id);
        }
        if (empty($user)) {
            return redirect()->back()
                ->with('error', 'User can not be update.');
        }
        $user->update($input);
        DB::table('model_has_roles')->where('model_id', $id)->delete();

        $user->assignRole($request->input('roles'));
        $user->syncPermissions($request->input('permission'));

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(user $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->withSuccess(__('User deleted successfully.'));
    }

    public function profile(Request $request, $id)
    {
        $data = User::find($id);

        return view('profile.index', compact('data'));
    }

    public function loginAsUser(Request $request, $id)
    {
        if (!(auth()->user()->group_id == config('project.user_group.Super Admin') || auth()->user()->group_id == config('project.user_group.Admin'))) {
            return redirect()->back()->with('error', 'You are not authorized for the action');
        }
        if (!empty($id) && !empty(filter_var($id, FILTER_VALIDATE_INT))) {
            $id = filter_var($id, FILTER_VALIDATE_INT);
        }

        if (!empty($id)) {
            $request->session()->put('loginFromId', auth()->user()->id);
            $request->session()->put('loginFromUrl',  url()->current());
            Auth::loginUsingId($id, true);
            // user info in session store start
            // $user = User::find($id);

            // if(!empty($user)) {
            //     $request->session()->put('loginUserInfo', $user);

            //     $table  = $user->company_slug??'';
            //     $table  = ($table)?str_replace('-', '_', $table) . '_activity_log':'activity_log';


            // }


            return redirect()->route('backend.dashboard');
        } else {
            return redirect()->back()->with('error', 'User not exists');
        }
    }

    public function loginAsAdmin(Request $request, $id)
    {
        if (!empty($id)) {
            Auth::loginUsingId($id, true);
            $request->session()->forget('loginFromId');
            return redirect()->route('backend.dashboard');
        } else {
            return redirect()->back()->with('error', 'User not exists');
        }
    }
}
