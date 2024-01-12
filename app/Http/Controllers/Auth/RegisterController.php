<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Common;
use App\Http\Controllers\Controller;
use App\Models\ProfileGroup;
use App\Models\Role;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;


    protected $redirectTo = '/backend/dashboard';


    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone_number' =>['required', 'digits:10','numeric'],
            'address' => ['nullable', 'string', 'max:400'],
            'city' => ['nullable', 'string', 'max:255'],
            'zip_code' => ['nullable','digits:6','numeric'],
            'state' => ['nullable','string'],
            'country' => ['nullable','string']
        ]);
    }

    protected function create(array $data)
    {
        // $role = Role::where('name','Client')->first();
        // if(empty($role)){
        //     $role = new Role();
        //     $role->name = 'Client';
        //     $role->guard_name = 'web';
        //     $role->description = 'Client';
        //     $role->status = 1;
        //     $role->save();
        // }
        $role = Role::where('name','Client')->first();
        if(empty($role)){
            return redirect()->back();
        }

        $user =  User::create([
            'name'     => $data['name'],
            'slug'     => Common::slugify($data['name']),
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'phone_number' => $data['phone_number'],
            'address' => $data['address'],
            'city' => $data['city'],
            'zip_code' => $data['zip_code'],
            'state' => $data['state'],
            'country' => $data['country'],
        ]);
        $user->assignRole($role->id);
        $val = 1;
        $group = ProfileGroup::create([
            'profile_name' => 'Default',
            'user_id' => $user->id,
            'default_profile' => $val,
            'status' => $val,
            'profile_slug' => $user->slug,
        ]);
        $temp = Template::create([
            'user_id' => $user->id,
            'profile_id' => $group->id,
            'template' => 'basic',
        ]);
         ProfileGroup::where('id',$group->id)->update([
            'temp_id' => $temp->id,
        ]);

        return $user;
    }
}
