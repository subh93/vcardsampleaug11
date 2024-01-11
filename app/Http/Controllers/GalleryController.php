<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\CompanyAssignUser;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\ProfileGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class GalleryController extends Controller
{

    public function index()
    {

        $user = Auth::user();
        $company = CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }

        $id = session('group_id');
        $group_id = ProfileGroup::select('id','temp_id')->where('id', $id)->where('user_id', $user->id)->first();
        $menu = Menu::where('user_id', $user->id)->where('profile_group_id', $id)->where('temp_id',$group_id->temp_id)->pluck('menu_slug')->toArray();
        if (empty($menu)) {
            return redirect()->route('profile.index');
        }
        if (!in_array('gallery',$menu)) {
            return redirect()->route('profile.index');
        }
        $gallery = Gallery::where('user_id', $user->id)->where('profile_group_id', $group_id->id)->where('temp_id',$group_id->temp_id)->get();
        $media_base_url = config('constants.media_base_url');

        return view('profile.gallery', compact('gallery', 'user', 'media_base_url'));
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
            'gallery' => $imgvalidate,
            'name' => 'required|string|regex:/^[A-Za-z\s_-]+$/'
        ]);

        if (!empty($request->hidden)) {
            $data = [];
            if (!empty($validate['gallery'])) {
                $name = $validate['name'];
                $image = $validate['gallery'];
                $imgae_name = Common::uploadImage($name, $image);
                $data['gallery'] = $imgae_name;
            }
            $data['name'] = $validate['name'];
            $gallery = Gallery::where('id', $request->hidden)->update($data);
        } else {
            $name = $validate['name'];
            $image = $validate['gallery'];
            $imgae_name = Common::uploadImage($name, $image);

            $gallery = Gallery::create([
                'gallery' => $imgae_name,
                'company_id' => $company->company_id,
                'user_id' => $user,
                'name' =>  $validate['name'],
                'profile_group_id' => $group_id->id,
                'visibility' => $visibility,
                'temp_id' => $group_id->temp_id,
            ]);
        }
        if ($gallery) {
            return redirect()->back()->with('success', 'Gallery Updated Successfully');
        }
    }

    public function destroy($id)
    {
        $img = Gallery::find($id);
        $img->delete();
        if ($img) {
            return redirect()->back()->with('success', 'Image deleted successfully');
        }
    }

    public function storeSetting(Request $request)
    {
        if (!empty($request->value)) {
            Gallery::where('id', $request->id)->update(['visibility' => $request->value]);
        }
    }
}
