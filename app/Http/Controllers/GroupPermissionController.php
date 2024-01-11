<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\GroupPermission;
use Auth;
use App\Models\Permission;
use Illuminate\Http\Request;

class GroupPermissionController extends Controller
{

    public function __construct()
    {
        $this->Permission = new Permission;
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $norec = 20;
        $where=[];
        if(!empty($request->all())){

            if(!empty($request->get('group'))){
                $where[]=['group_name','like','%'.$request->get('group').'%'];
            }
            if($request->get('status') != "") {
                $where[]=['status',$request->get('status')];
            }
        }
        if(!empty(request('sort')) && !empty(request('direction'))) {
            $column = request('sort');
            $direction = request('direction');
            $lists =GroupPermission::where($where)->orderBy($column,$direction)->paginate($norec);
        } else {
            $lists =GroupPermission::where($where)->paginate($norec);
        }
        return view('GroupPermission.index',compact('lists'));
    }

    public function create()
    {
        $controllers = $this->Permission->controllerList();
        return view('GroupPermission.create',compact('controllers'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $actions = $permission_name = [];
        foreach ($data['action'] as $key => $value) {
            $permissions = Permission::select('action')->where('display_name',$value)->where('status',1)->first();
            $actions[]  =  $permissions->action;
            $permission_name[]  =  $value;
        }
        $ins['group_name'] = $data['group'];
        $ins['permission_name'] = implode(',',$permission_name);
        $ins['controller_name'] = $data['controller'];
        $ins['action'] = implode(',',$actions);
        $ins['status'] = 1;
        $ins['created_by_user_id'] = auth()->user()->id;
        $group = GroupPermission::create($ins);
        if($group){
            return redirect()->route('group.permission.index')->with('success','Group Added Successfully');
        }else{
            return redirect()->route('group.permission.index')->with('error',"Something wen't wrong! please try again later");
        }
    }

    // public function show(Permission $permission)
    // {
    //     return view('GroupPermission.show',compact('permission'));
    // }

    public function edit(Permission $permission,$id)
    {
        $controllers = $this->Permission->controllerList();
        $group = GroupPermission::where('id',$id)->first();
        return view('GroupPermission.edit',compact('group','controllers'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        $actions = $permission_name = [];
        foreach ($data['action'] as $key => $value) {
            $permissions = Permission::select('action')->where('display_name',$value)->where('status',1)->first();
            $actions[]  =  $permissions->action;
            $permission_name[]  =  $value;
        }
        $ins['group_name']         = $data['group'];
        $ins['permission_name']    = implode(',',$permission_name);
        $ins['controller_name']    = $data['controller'];
        $ins['action']             = implode(',',$actions);
        $ins['updated_by_user_id'] = auth()->user()->id;
        $group                     = GroupPermission::where('id',$id)->update($ins);
        if($group){
            return redirect()->route('group.permission.index')->with('success','Group Updated Successfully');
        }else{
            return redirect()->route('group.permission.index')->with('error',"Something wen't wrong! please try again later");
        }
    }

    // public function destroy(Permission $permission)
    // {
    //     $permission->delete();
    //     return redirect()->route('GroupPermission.index')->with('success',__('Permission deleted successfully.'));
    // }

    public function getActions(Request $request) {
        $data=$request->all();
        $controller = $data['controller'];
        $actions = $this->Permission->actionList($controller);
        if(!empty($actions)){
            return response()->json(['data' => $actions, 'status' => 200]);
        }else{
            return response()->json(['data' => [], 'status' => 400]);
        }
    }

}
