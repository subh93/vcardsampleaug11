<?php

namespace App\Http\Controllers;

use App\Models\GroupPermission;
use Auth;
use App\Models\Role;
use App\Models\UserRole;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{

    public function __construct()
    {
        $this->Role         = new Role;
        $this->UserRole     = new UserRole;
        $this->Permission   = new Permission;
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $norec = 20;
        $where = [];
        if (!empty($request->all())) {
            if (!empty($request->get('norec'))) {
                $norec = $request->get('norec');
            }
            if (!empty($request->get('name'))) {
                $where[] = ['name', 'like', '%' . $request->get('name') . '%'];
            }
            if ($request->get('status') != "") {
                $where[] = ['status', $request->get('status')];
            }
        }

        if (!empty(request('sort')) && !empty(request('direction'))) {
            $column = request('sort');
            $direction = request('direction');
            $lists = $this->Role->search($where)->orderBy($column, $direction)->list($norec);
        } else {
            $lists = $this->Role->search($where)->list($norec);
        }


        return view('role.index', compact('lists'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(Request $request)
    {
        $this->roleValidate($request);
        $data = $request->all();
        $createdby_userid   = Auth::user()->id;
        $updatedby_userid   = Auth::user()->id;
        $data['createdby_userid']   = $createdby_userid;
        $data['updatedby_userid']   = $updatedby_userid;
        $data['guard_name']         = 'web';

        $this->Role->create($data);
        return redirect()->route('roles.index')->with('success', __('Role Successfully created.'));
    }

    public function show(Role $role)
    {
        return view('role.show', compact('role'));
    }

    public function edit(Role $role)
    {
        return view('role.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $this->roleValidate($request, $role->id);
        $data = $request->all();
        $id_where = $role_data = [];
        $name                      = isset($data['name']) ? filter_var($data['name'], FILTER_SANITIZE_STRING) : '';
        $description               = isset($data['description']) ? filter_var($data['description'], FILTER_SANITIZE_STRING) : '';
        $status                    = isset($data['status']) ? filter_var($data['status'], FILTER_VALIDATE_INT) : '';
        $id_where[]                = ['id', $role->id];
        $role_data['name']         = $name;
        $role_data['description']  = $description;
        $role_data['status']       = $status;

        $createdby_userid_roleold  = $this->Role::select('id')->where([['id', $role->id]])->first();
        $createdby_userid          = Auth::user()->id;
        $updatedby_userid          = Auth::user()->id;
        if ($createdby_userid_roleold == null) {
            $role_data['createdby_userid']         = $createdby_userid;
            $role_data['updatedby_userid']         = $updatedby_userid;
            $this->Role->create($role_data);
        } else {
            $role_data['updatedby_userid']         = $updatedby_userid;
            $this->Role->where($id_where)->update($role_data);
        }

        return redirect()->route('roles.index')->with('success', __('Role updated successfully.'));
    }

    public function destroy(Role $role)
    {
        $user_count = $this->UserRole->where('role', $role->id)->count();
        if (empty($user_count)) {
            $role->delete();
            return redirect()->route('roles.index')->with('success', __('Role deleted successfully.'));
        } else {
            return redirect()->route('roles.index')->with('error', __('Role is assigned to users, can not delete assigned role.'));
        }
    }

    private function roleValidate($request, $id = null)
    {
        $validate['name']        = 'required|unique:roles,name,NULL,id|max:255';
        if (!empty($id)) {
            $validate['name']    = 'required|unique:roles,name,' . $id . ',id|max:255';
        }
        $validate['status']      = 'required';
        $validate['description'] = 'required';

        $messages = [
            'name.required'        => __('Please enter role name.'),
            'name.unique'          => __('Role name already exist.'),
            'status.required'      => __('Please select status.'),
            'description.required' => __('Please enter description.'),
        ];
        $request->validate($validate, $messages);
    }

    public function permissions($id)
    {
        $role = Role::find($id);
        $existingPermissions = $permissions = [];
        $permission_ids = DB::table('role_has_permissions')->where('role_id', $id)->pluck('group_permission_id')->toArray();
        $role_permission = GroupPermission::whereIn('id', $permission_ids)->pluck('id')->toArray();
        if (!empty($role_permission)) {
            $existingPermissions = $role_permission;
        }
        $per = Permission::orderBy('controller')->get();
        if(!empty($per)){
            $permissions = GroupPermission::select('id','controller_name','group_name')->get();
            $controller = GroupPermission::pluck('controller_name','controller_name');
        }
        return view('role.groupPermissions', compact('role', 'permissions', 'existingPermissions','controller'));
    }

    public function updatePermissions(Request $request, $id)
    {
        $role = Role::find($id);
        $var = '';
        $requestData = $request->all();
        $permissions = $requestData['grouppermission'];
        $group_pers = GroupPermission::select('id','action','controller_name')->whereIn('id',$permissions)->get();
        foreach ($group_pers as $key => $group) {
            $actions = explode(',',$group->action);
            foreach ($actions as $value) {
                $permi = Permission::select('id')->where(['controller'=>$group->controller_name,'action'=>$value])->first();
                if(!empty($permi)){
                    $var = DB::table('role_has_permissions')->updateOrInsert(['permission_id' => $permi->id,'role_id' => $role->id],[
                        'permission_id'       => $permi->id,
                        'role_id'             => $role->id,
                        'group_permission_id' =>$group->id
                    ]);
                }
            }
        }
        if(!empty($var)){
            return redirect()->route('roles.index')->with('success', __('Role permissions updated successfully.'));
        }else{
            return redirect()->back()->with('error', __('some error occure try again later'));
        }
    }
}
