<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\ProfileGroup;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CompanyController extends Controller
{

    public function index(Request $request)
    {
        $key = ['id', 'name', 'logo', 'phone', 'email', 'contact_person', 'location', 'location_type', 'status'];
        $user = auth()->user()->id;
        $where = $data = [];
        if (!empty($request['name'])) {
            $where[] = ['name', 'like', '%' . $request['name'] . '%'];
        }
        if (!empty($request['phone'])) {
            $where[] = ['phone', 'like', '%' . $request['phone'] . '%'];
        }
        if (!empty($request['location'])) {
            $where[] = ['location', 'like', '%' . $request['location'] . '%'];
        }
        if (!empty($request['contact_person'])) {
            $where[] = ['contact_person', 'like', '%' . $request['contact_person'] . '%'];
        }
        if (!empty($request['email'])) {
            $where[] = ['email', 'like', '%' . $request['email'] . '%'];
        }
        if (auth()->user()->hasRole('Super Admin')) {
            $cum =  CompanyAssignUser::select('company_id')->where('user_id', $user)->get();
            if (!empty($cum)) {
            $data = Company::select($key)->where($where)->latest()->paginate(12);
            }
        } else {
            $cum =  CompanyAssignUser::select('company_id')->where('user_id', $user)->get();
            if (!empty($cum)) {
                $data = Company::select($key)->where($where);
                $companyIds = $cum->pluck('company_id')->toArray();
                $data = $data->whereIn('id', $companyIds);
                $data = $data->latest()->paginate(12);
            }
        }
        $media_base_url = config('constants.media_base_url');

        return view('company.index', compact('data', 'media_base_url', 'cum'));
    }

    public function create()
    {
        return view('company.create');
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate(Company::$validatecreate);

        $name = $validatedData['name'];
        if (!empty($validatedData['logo'])) {
            $image = $validatedData['logo'];
            $logo = Common::uploadImage($name, $image);
            $validatedData['logo'] = $logo;
        }
        $slug = Common::slugify($name);
        $validatedData['slug'] = $slug;
        $company = Company::create($validatedData);
        $companyId = $company->id;
        $pervious_comp = Company::where('id', $companyId)->first();

        if (!empty($pervious_comp)) {
            $pervious_comp->slug = $slug . '-' . $companyId;
            $pervious_comp->update();
        }
        $user = Auth::user()->id;
        CompanyAssignUser::create([
            'company_id' => $company->id,
            'user_id' => $user,
            'status' => $request->status,
        ]);
        $val = 1;
        $companyId = ProfileGroup::select('id', 'company_id', 'profile_name', 'temp_id')->where('user_id', $user)->where('default_profile', $val)->first();

        if (empty($companyId)) {
            $newCompanyIds = $company->id;
            ProfileGroup::where('user_id', $user)->where('default_profile', $val)->update([
                'company_id' => $newCompanyIds,

            ]);
        } else {
            $newCompanyIds = $companyId->company_id . ',' . $company->id;
            ProfileGroup::where('user_id', $user)->where('default_profile', $val)->update([
                'company_id' => $newCompanyIds,

            ]);
        }
        $setting = Setting::where(['user_id' => $user, 'profile_group_id' => $companyId->id, 'temp_id' => $companyId->temp_id])->first();
        if (empty($setting)) {
            Setting::create([
                'company_id' => $company->id,
                'user_id' => $user,
                'profile_group_id' => $companyId->id,
                'temp_id' => $companyId->temp_id,
            ]);
        }

        $group_id = $companyId->id;
        $group_name = $companyId->name;
        session(['group_id' => $group_id, 'group_name' => $group_name]);

        return redirect()->route('company.index')
            ->with('success', 'company created successfully.');
    }

    public function edit($id)
    {
        $data = Company::find($id);
        $media_base_url = config('constants.media_base_url');

        return view('company.edit', compact('data', 'media_base_url'));
    }
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name'  => 'required|string|regex:/^[A-Za-z\s_-]+$/',
            // 'phone' => 'required|digits:10|numeric|unique:companies,phone,'. $id . ',id',
            'location' => 'required',
            'logo'     => 'nullable',
            'description' => 'nullable',
            'contact_person'  => 'required|string|regex:/^[A-Za-z\s_-]+$/',
            'status'          => 'required',
        ]);

        $company = Company::find($id);

        $name = $validatedData['name'];

        if (!empty($validatedData['logo'])) {
            $image = $validatedData['logo'];
            $logo = Common::uploadImage($name, $image);
            $validatedData['logo'] = $logo;
        }
        if (!empty($validatedData['cover_photo'])) {
            $imagecover = $validatedData['cover_photo'];
            $cover_photo = Common::uploadImage($name, $imagecover);
            $validatedData['cover_photo'] = $cover_photo;
        }
        $company->update($validatedData);
        $user = Auth::user();
        $compAssign = CompanyAssignUser::select('id')->where('user_id', $user->id)
            ->where('company_id', $company->id)
            ->first();
        if ($compAssign) {
            $compAssign->update([
                'status' => $request->status,
            ]);
        }

        return redirect()->route('company.index')
            ->with('success', 'Company updated successfully');
    }

    public function show($id)
    {
        $data = Company::find($id);
        $media_base_url = config('constants.media_base_url');

        return view('company.show', compact('data', 'media_base_url'));
    }
    public function destroy($id)
    {
        $user = auth()->user()->id;
        $comp = Company::find($id);
        $compAssign = CompanyAssignUser::where('company_id', $comp->id)->first();
        $comp->delete();
        $compAssign->delete();

        return redirect()->route('company.index')
            ->withSuccess(__('company deleted successfully.'));
    }
}
