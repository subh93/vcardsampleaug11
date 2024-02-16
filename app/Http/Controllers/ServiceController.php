<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Brand;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\Menu;
use App\Models\ProfileGroup;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ServiceController extends Controller
{

    public function index()
    {
        $categories = "";
        $errorMessage = "";
        $key = ['id', 'icon', 'tittle', 'description'];
        $user = Auth::user();
        $id = session('group_id');
        $group_id = ProfileGroup::select('id', 'temp_id', 'brand_id')->where('id', $id)->where('user_id', $user->id)->first();
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
        $brand = $group_id->brand_id;
        
        if (empty($group_id->brand_id)) {

            $id = session('group_id');
            $group_id = ProfileGroup::select('id', 'temp_id')->where('id', $id)->where('user_id', $user->id)->first();
            $menu = Menu::where('user_id', $user->id)->where('profile_group_id', $id)->where('temp_id', $group_id->temp_id)->pluck('module')->toArray();

            if (empty($menu)) {
                return redirect()->route('profile.index');
            }

            if (!in_array('Service', $menu)) {
                return redirect()->route('profile.index');
            }

            $services = Service::select($key)->where('user_id', $user->id)->where('profile_group_id', $group_id->id)->where('temp_id', $group_id->temp_id)->get();

            $media_base_url = config('constants.media_base_url');

            return view('profile.service', compact('services', 'user', 'media_base_url','brand'));

        } else {

            $api = 'get/service/categories/' . $group_id->brand_id;
            $method = 'get';
            $baseurl = config('project.url.servicelist');
            $apiUrl = $baseurl . $api;
            $response = Http::get($apiUrl);

            if ($response->status() == 200) {
                $res = $response->json();
                if (($res['msg_type'] === 'success' && $res['total_count'] > 0)) {
                    $categories = $res['data']['category'];

                    return view('profile.service', compact('categories', 'errorMessage','brand'));

                } else {

                    $errorMessage = 'Data not found';

                    return view('profile.service', compact('categories', 'errorMessage','brand'));
                }
            }
        }
        // } else {
        //     // $errorMessage = "There is something error";
        //     $id = session('group_id');
        //         $group_id = ProfileGroup::select('id','temp_id')->where('id', $id)->where('user_id', $user->id)->first();
        //         $menu = Menu::where('user_id', $user->id)->where('profile_group_id', $id)->where('temp_id',$group_id->temp_id)->pluck('module')->toArray();
        //         if (empty($menu)) {
        //             return redirect()->route('profile.index');
        //         }
        //         if (!in_array('Service', $menu)) {
        //             return redirect()->route('profile.index');
        //         }
        //         $services = Service::select($key)->where('user_id', $user->id)->where('profile_group_id', $group_id->id)->where('temp_id',$group_id->temp_id)->get();
        //         $media_base_url = config('constants.media_base_url');
        //     return view('profile.service', compact('services', 'user', 'media_base_url','errorMessage'));
        // }
        // return view('profile.service', compact('categories', 'errorMessage'));

        //  else {
        //     $id = session('group_id');
        //     $group_id = ProfileGroup::select('id','temp_id')->where('id', $id)->where('user_id', $user->id)->first();
        //     $menu = Menu::where('user_id', $user->id)->where('profile_group_id', $id)->where('temp_id',$group_id->temp_id)->pluck('module')->toArray();
        //     if (empty($menu)) {
        //         return redirect()->route('profile.index');
        //     }
        //     if (!in_array('Service', $menu)) {
        //         return redirect()->route('profile.index');
        //     }
        //     $services = Service::select($key)->where('user_id', $user->id)->where('profile_group_id', $group_id->id)->where('temp_id',$group_id->temp_id)->get();
        //     $media_base_url = config('constants.media_base_url');
        // return view('profile.service', compact('services', 'user', 'media_base_url'));
        // }

    }
    public function update(Request $request)
    {
        $visibility = 1;
        $user = Auth::user()->id;
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user)->first();
        $sessionName = session('group_id');
        $group_id = ProfileGroup::select('id', 'temp_id')->where('id', $sessionName)->first();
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
            'description' => 'required|string|max:300',
            'tittle' => 'required|string|max:100'
        ]);

        if (!empty($request->hidden)) {
            $data = [];
            if (!empty($validate['logo'])) {
                $name = $validate['tittle'];
                $image = $validate['logo'];
                $imgae_name = Common::uploadImage($name, $image);
                $data['icon'] = $imgae_name;
            }
            $data['tittle'] = $validate['tittle'];
            $data['description'] = $validate['description'];
            $service = Service::where('id', $request->hidden)->update($data);
        } else {
            $name = $validate['tittle'];
            $image = $validate['logo'];
            $imgae_name = Common::uploadImage($name, $image);
            $data['icon'] = $imgae_name;

            $service = Service::create([
                'icon' => $imgae_name,
                'tittle' => $validate['tittle'],
                'description' => $validate['description'],
                'user_id' => $user,
                'company_id' => $company->company_id,
                'profile_group_id' => $group_id->id,
                'visibility' => $visibility,
                'temp_id' => $group_id->temp_id,
            ]);
        }
        if ($service) {
            return redirect()->back()->with('success', 'Service Updated Successfully');
        }
    }

    public function destroy($id)
    {
        $service = Service::find($id);
        $service->delete();
        if ($service) {
            return redirect()->back()->with('success', 'Service deleted Successfully');
        }
    }

    public function storeSetting(Request $request)
    {
        if (!empty($request->value)) {
            Service::where('id', $request->id)->update(['visibility' => $request->value]);
        }
    }
}
