<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\Desigination;
use App\Models\Form;
use App\Models\Home;
use App\Models\Profile;
use App\Models\ProfileGroup;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserTranslation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProfileController extends Controller
{
    use ValidatesRequests;

    function __construct()
    {
    }

    public function index(Request $request)
    {
        $template = $request->temp;
        $home = $social_links = [];
        $key = ['profile_tittle', 'location', 'banner', 'address', 'whatsapp', 'facebook', 'instagram', 'twitter', 'globe'];
        $user = Auth::user();
        $company =  CompanyAssignUser::select('company_id')->where('user_id', $user->id)->first();
        if (empty($company)) {
            return redirect('backend/dashboard')->with('error', 'Create company first');
        }
        if (!empty($request->id)) {
            $group_id = ProfileGroup::select('id', 'profile_name')->where('id', $request->id)->where('user_id', $user->id)->first();
            $group = $group_id->id;
            $group_name = $group_id->name;
            session(['group_id' => $group, 'group_name' => $group_name]);
        }
        $id = session('group_id');
        $group_id = ProfileGroup::select('id')->where('id', $id)->where('user_id', $user->id)->first();

        if (!empty($group_id)) {
            $home = Home::select($key)->where('user_id', $user->id)->where('profile_group_id', $group_id->id)->first();
            if (!empty($home->facebook)) {
                $social_links['facebook']  = $home->facebook;
            }
            if (!empty($home->whatsapp)) {
                $social_links['whatsapp']  = $home->whatsapp;
            }
            if (!empty($home->twitter)) {
                $social_links['twitter']   = $home->twitter;
            }
            if (!empty($home->instagram)) {
                $social_links['instagram'] = $home->instagram;
            }
            if (!empty($home->globe)) {
                $social_links['website'] = $home->globe;
            }
        }
        $profile = User::where('id', auth()->user()->id)->first();
        $media_base_url = config('constants.media_base_url');
        $desigination = Desigination::where('group_id', $id)->where('user_id', Auth::user()->id)->first();
        return view('profile.index', compact('home', 'user', 'media_base_url', 'profile', 'social_links', 'desigination', 'template'));
    }

    public function about()
    {
        return view('profile.about');
    }

    public function create()
    {
        return view('profile.create');
    }


    public function store(Request $request)
    {
        $user = Auth::user()->id;
        $session = session('group_id');
        $data = ProfileGroup::find($session);
        $validate = $request->validate([
            'image' => 'nullable',
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'designation' => 'required|string',
            'profile_name' => 'required|string',
            'company_id' => 'required',
            'status' => 'nullable',
            'profile_slug' => 'required|unique:profile_groups,profile_slug,'.$session,
        ]);
        $data = [];
        if (!empty($validate['image'])) {
            $name = $validate['name'];
            $image = $validate['image'];
            $profileImage = Common::uploadImage($name, $image);
            $data['image'] = $profileImage;
        }

        $data['name'] = $validate['name'];
        UserTranslation::where('user_id', $request->profileId)->update($data);

        $user = User::where('id', $request->profileId)->update([
            'email' => $validate['email'],
            'phone_number' => $validate['phone']
        ]);
        $group_id = session('group_id');
        $desigination = Desigination::where('group_id', $group_id)->where('user_id', Auth::user()->id)->first();
        if (empty($desigination)) {
            Desigination::create([
                'user_id' => Auth::user()->id,
                'group_id' => $group_id,
                'desigination' => $validate['designation'],
            ]);
        } else {
            $desigination->update([
                'desigination' => $validate['designation'],
            ]);
        }
        $session = session('group_id');
        $string = implode(', ', $request->company_id);
        $validate['company_id'] = $string;
        $data = ProfileGroup::find($session);
        $data->update($validate);

        $setting = Setting::where('user_id', Auth::user()->id)->where('profile_group_id', $group_id)->where('temp_id',$data->temp_id)->first();
        if (empty($setting)) {
            Setting::create([
                'user_id' => Auth::user()->id,
                'temp_id' => $data->temp_id,
                'profile_group_id' => $group_id,
                'phone_visibility' => 1,
                'whatsapp_visibility' => 1,
                'email_visibility' => 1,
                'website_visibility' => 1,
                'social_visibility' => 1,
                'tittle_visibility' => 1,
                'location_visibility' => 1,
                'address_visibility' => 1,
                'qrcode_visibility' => 1,
                'logo_visibility' => 1,
                'desigination_visibility' => 1,
            ]);
        }

        if ($user) {
            return redirect()->back()->with('success', 'Data updated successfully');
        } else {
            return redirect()->back()->with('error', "something wen't wrong try after sometime");
        }
    }


    public function show(Profile $product)
    {
        return view('profile.show', compact('product'));
    }


    public function edit(Profile $product)
    {
        return view('profile.edit', compact('product'));
    }


    public function update(Request $request)
    {
        $requestData = $request->all();
        $user = Auth::user()->id;
        $companyId = CompanyAssignUser::select('company_id')->where('user_id', $user)->first();
        $companyName = Company::select('name', 'id')->where('id', $companyId->company_id)->first();
        $sessionName = session('group_id');
        $group_id = ProfileGroup::select('id')->where('id', $sessionName)->first();
        $home = Home::select('id')->where('user_id', $user)->where('profile_group_id', $group_id->id)->first();
        $validate = $request->validate([
            'profile_tittle' => 'required|string|max:100',
            'location' => 'required|string|max:500',
            'banner'   => 'nullable',
            'address'  => 'required'
        ]);

        $name = $companyName->name;

        if (!empty($validate['banner'])) {
            $image = $validate['banner'];
            $imageName = Common::uploadImage($name, $image);
            $data['banner'] = $imageName;
        }
        $data['profile_tittle'] = $validate['profile_tittle'];
        $data['location'] = $validate['location'];
        if (!empty($validate['address'])) {
            $data['address'] = $validate['address'];
        }

        if (!empty($requestData['media']['facebook'])) {
            $data['facebook'] = $requestData['media']['facebook'];
        }
        if (!empty($requestData['media']['whatsapp'])) {
            $data['whatsapp'] = $requestData['media']['whatsapp'];
        }
        if (!empty($request['media']['instagram'])) {
            $data['instagram'] = $request['media']['instagram'];
        }
        if (!empty($request['media']['twitter'])) {
            $data['twitter'] = $request['media']['twitter'];
        }
        if (!empty($request['media']['website'])) {
            $data['globe'] = $request['media']['website'];
        }

        if (!empty($home)) {
            $home = Home::where('id', $home->id)->update($data);
        } else {
            $data['user_id'] = $user;
            $data['company_id'] = $companyName->id;
            $data['profile_group_id'] = $group_id->id;
            $home = Home::create($data);
        }
        if ($home) {
            return redirect()->back()->with('success', 'Data updated successfully');
        } else {
            return redirect()->back()->with('error', "something wen't wrong try after sometime");
        }
    }


    public function socialDelete(Request $request)
    {
        $input = $request->rem;
        $data = [];
        if ($input == 'whatsapp') {
            $data['whatsapp'] = '';
        } elseif ($input == 'facebook') {
            $data['facebook'] = '';
        } elseif ($input == 'instagram') {
            $data['instagram'] = '';
        } elseif ($input == 'twitter') {
            $data['twitter'] = '';
        } else {
            $data['globe'] = '';
        }
        $home = Home::where('user_id', Auth::user()->id)->update($data);
        if ($home) {
            return response()->json(['data' => 'success', 'status' => 200]);
        } else {
            return response()->json(['data' => 'error', 'status' => 400]);
        }
    }

    public function contact(Request $request)
    {
        $id = '';
        $data = '';
        $form = DB::table('open_form')->where('id', $id)->get();
        if (!empty($form) && count($form) > 0) {
            $formData = $form[0];
            $data = $form[0]->form_data;
        }
        return view('profile.contact', compact('data'));
    }

    public function storeForm(Request $request)
    {
        $data = [];
        $data['form_data'] = $request->formData;
        $form = Form::create($data);
        if ($form) {
            Session::flash('success', 'Save Successfully');
            return 'success';
        } else {
            Session::flash('error', 'Error');
            return 'error';
        }
    }
    public function updateprofile(Request $request)
    {

        $user = Auth::user()->id;
        $about = User::select('id')->where('id', $user)->first();

        $validate = $request->validate([
            'name' => 'nullable|string|max:100|regex:/^[A-Za-z\s_-]+$/',
            'email' => 'nullable',
            'phone' => 'nullable'
        ]);

        $about->update([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'phone_number' => $validate['phone'],
        ]);

        return view('profile.index');
    }

    public function genrateQrCode()
    {
        $group_id = session('group_id');
        $profilegrp = ProfileGroup::select('profile_slug','user_id')->where('id',$group_id)->first();
      
        $png = QrCode::format('png')->size(250)->generate(route('visiting.card', ['name' => $profilegrp->profile_slug]));
        $qr = imagecreatefrompng('data:image/png;base64,' . base64_encode($png));
        imagepng($qr, public_path('img/qrcode/' . $profilegrp->profile_slug . '_QRCode.png'));
        $filePath = 'locomedia/digital/card/qr/' . $profilegrp->profile_slug . '_QRCode.png';

        $path = Storage::disk('s3')->put($filePath, file_get_contents(public_path('img/qrcode/' . $profilegrp->profile_slug . '_QRCode.png')));
        $path = Storage::disk('s3')->url($path);
        return 'true';
    }
}
