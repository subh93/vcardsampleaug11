<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Brand;
use App\Models\Client;
use App\Models\CompanyAssignUser;
use App\Models\Menu;
use App\Models\ProfileGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $key = ['id', 'logo', 'name', 'description'];
        $user = Auth::user();
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
      
        $id = session('group_id');
        $group_id = ProfileGroup::select('id','temp_id')->where('id', $id)->where('user_id', $user->id)->first();
        $menu = Menu::where('user_id', $user->id)->where('profile_group_id', $id)->where('temp_id', $group_id->temp_id)->pluck('menu_slug')->toArray();
        if (empty($menu)) {
            return redirect()->route('profile.index');
        }
        if (!in_array('client', $menu)) {
            return redirect()->route('profile.index');
        }
        $clients = Client::select($key)->where('user_id', $user->id)->where('profile_group_id', $group_id->id)->where('temp_id', $group_id->temp_id)->get();
        $media_base_url = config('constants.media_base_url');

        return view('profile.client', compact('clients', 'user', 'media_base_url'));
    }

    public function update(Request $request)
    {
        $visibility = 1;
        $user = Auth::user()->id;
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user)->first();
        $sessionName = session('group_id');
        $group_id = ProfileGroup::select('id','temp_id')->where('id', $sessionName)->first();
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
        if (!empty($request->hidden)) {
            $imgvalidate = 'nullable';
        } else {
            $imgvalidate = 'required';
        }
        $validate = $request->validate([
            'logo' => $imgvalidate,
            'name' => 'required|string|regex:/^[A-Za-z\s_-]+$/',
            'description' => 'required|string|max:500'
        ]);


        if (!empty($request->hidden)) {
            $data = [];
            if (!empty($validate['logo'])) {

                $name = $validate['name'];
                $image = $validate['logo'];
                $imgae_name = Common::uploadImage($name, $image);
                $data['logo'] = $imgae_name;
            }
            $data['name'] = $validate['name'];
            $data['description'] = $validate['description'];

            $client = Client::where('id', $request->hidden)->update($data);
        } else {
            $name = $validate['name'];
            $image = $validate['logo'];
            $imgae_name = Common::uploadImage($name, $image);

            $client = Client::create([
                'logo' => $imgae_name,
                'name' => $validate['name'],
                'description' => $validate['description'],
                'user_id' => $user,
                'company_id' => $company->company_id,
                'profile_group_id' => $group_id->id,
                'visibility' => $visibility,
                'temp_id' => $group_id->temp_id,
            ]);
        }
        return redirect()->back()->with('success', 'Client Added Successfully');;
    }

    public function destroy($id)
    {
        $client = Client::find($id);
        $client->delete();
        return redirect()->back()->withSuccess(__('Client deleted successfully.'));
    }

    public function storeSetting(Request $request)
    {
        if (!empty($request->value)) {
            Client::where('id', $request->id)->update(['visibility' => $request->value]);
        }
    }
}
