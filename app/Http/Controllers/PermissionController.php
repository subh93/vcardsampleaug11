<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use Auth;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->Permission = new Permission;
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $norec = 20;
        $where=[];
        if(!empty($request->all())){
            if(!empty($request->get('norec'))) {
                $norec=$request->get('norec');
            }
            if(!empty($request->get('controller'))){
                $where[]=['controller','like','%'.$request->get('controller').'%'];
            }
            if(!empty($request->get('action'))){
                $where[]=['action','like','%'.$request->get('action').'%'];
            }
            if(!empty($request->get('name'))){
                $where[]=['display_name','like','%'.$request->get('name').'%'];
            }
            if($request->get('status') != "") {
                $where[]=['status',$request->get('status')];
            }
        }
        if(!empty(request('sort')) && !empty(request('direction'))) {
            $column = request('sort');
            $direction = request('direction');
            $lists = $this->Permission->search($where)->orderBy($column,$direction)->list($norec);
        } else {
            $lists = $this->Permission->search($where)->list($norec);
        }

        return view('permissions.index',compact('lists'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $added_permissions = [];
        $cnt_actions = $this->Permission->controllerList();
        ksort($cnt_actions);
        $added_pers  = $this->Permission->orderBy('controller')->get();
        foreach($added_pers as $added_per) {
            $added_permissions[$added_per['controller']][] = $added_per['action'];
        }
        return view('permissions.create',compact('cnt_actions','added_permissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = $this->permissionValidate($request);
        if (empty($validator->errors)) {
            $data=$request->all();
            if(empty($data['description'])){
                $data['description'] = "";
            }
            $data['createdby_userid']   = Auth::user()->id;
            $data['updatedby_userid']   = Auth::user()->id;
            $data['name']               = $data['display_name'];
            $data['guard_name']         = 'web';
            $data['controller']         = $data['controller'];
            $this->Permission->create($data);

            $redis_key = $data['controller'].'_'.$data['action'];
            Common::setPermissionRedis($redis_key,$data['name']);
            return response()->json(['success'=>__('Added new records.')]);
        }
        return response()->json(['error'=>$validator->errors()->all()]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Permission $permission)
    {
        return view('permissions.show',compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Permission $permission)
    {
        $controllers = array_keys($this->Permission->controllerList());
        $actions = $this->Permission->actionList($permission['controller']);
        return view('permissions.edit',compact('permission','controllers','actions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Permission $permission)
    {
        $this->permissionValidate($request,$permission->id);
        $data = $request->all();
        $data['updatedby_userid']   = Auth::user()->id;

        $var = $this->Permission->updateOrCreate(['id'=>$permission->id],$data);
        $redis_key = $data['controller'].'_'.$data['action'];
        return redirect()->route('permissions.index') ->with('success',__('Permission updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')->with('success',__('Permission deleted successfully.'));
    }

    /**
     * Create validation rules for block
     *
     * @param  $request and $id (optional)
     *
     */
    private function permissionValidate($request,$id=null){
        $validate['controller']         = 'required|max:30|regex:/^[A-Z]+([a-zA-Z0-9_]+)*$/';
        $validate['action']             = 'required|unique:permissions,action,NULL,id,controller,'.$request->input('controller').'|max:30|regex:/^[a-zA-Z]+([a-zA-Z0-9_]+)*$/';
        if(!empty($id)){
            $validate['action']         = 'required|unique:permissions,action,'.$id.',id,controller,'.$request->input('controller').'|max:30|regex:/^[a-zA-Z]+([a-zA-Z0-9_]+)*$/';
        }
        $validate['display_name']       = 'required|unique:permissions,display_name,NULL,id,controller,'.$request->input('controller').'|max:50';
        if(!empty($id)){
            $validate['display_name']   = 'required|unique:permissions,display_name,'.$id.',id,controller,'.$request->input('controller').'|max:50';
        }
        $validate['status']             = 'required';

        $messages = [
           'controller.required'    => __('Please select controller name.'),
           'controller.regex'       => __('Please enter valid controller name(i.e User).'),
           'action.required'        => __('Please enter action name.'),
           'action.unique'          => __('Action name already exist in this controller.'),
           'action.regex'           => __('Please enter valid action name(i.e index).'),
           'display_name.required'  => __('Please enter permission name.'),
           'display_name.unique'    => __('Permission name already exist in this controller.'),
           'status.required'        => __('Please select status.'),
        ];
        $request->validate($validate,$messages);
    }

    public function actions(Request $request) {
        $data=$request->all();

        $controller = $data['controller'];
        $action = $data['action'];
        $actions = $this->Permission->actionList($controller);
        return view('permissions.action',compact('controller','action','actions'));
    }
}
