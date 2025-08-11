<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Brand;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $record = 12;
        $key = ['id', 'name', 'company_id', 'brand_code', 'email', 'phone', 'contact_person', 'logo', 'status'];
        $user = auth()->user()->id;
        $where = $data = [];
        if (!empty($request['name'])) {
            $where[] = ['name', 'like', '%' . $request['name'] . '%'];
        }
        if (!empty($request['phone'])) {
            $where[] = ['phone', 'like', '%' . $request['phone'] . '%'];
        }
        if (!empty($request['company_id'])) {
            $where[] = ['company_id', 'like', '%' . $request['company_id'] . '%'];
        }
        if (!empty($request['contact_person'])) {
            $where[] = ['contact_person', 'like', '%' . $request['contact_person'] . '%'];
        }
        if (!empty($request['email'])) {
            $where[] = ['email', 'like', '%' . $request['email'] . '%'];
        }

        if (auth()->user()->hasRole('super admin')) {
            $data = Brand::select($key)->where($where)->latest()->paginate($record);
        } else {
            // $cum = CompanyAssignUser::select('company_id')->where('user_id', $user)->first();
        $cum = CompanyAssignUser::select('company_id')->where('user_id', $user)->get();
        if ($cum->isNotEmpty()) {
            $companyIds = $cum->pluck('company_id');
            $data = Brand::select($key)->whereIn('company_id', $companyIds)->latest()->paginate($record);
            // $where[] = ['company_id', '=', $cum->company_id];
            // $data = Brand::select($key)->where($where)->latest()->paginate($record);
        }
            // if (!empty($cum)) {
            //     $where[] = ['company_id', '=', $cum->company_id];
            //     $data = Brand::select($key)->where($where)->latest()->paginate($record);
            // }
        }
        // $media_base_url = config('constants.media_base_url');

        // return view('brand.index', compact('data', 'media_base_url'));
        return view('brand.index', compact('data'));
    }

    public function create()
    {
        $name = [];
        $user = auth()->user()->id;
        // $cum =  CompanyAssignUser::select('company_id')->where('user_id', $user)->first();
        $cums = CompanyAssignUser::select('company_id')->where('user_id', $user)->get();
        // if (!empty($cum)) {
        //     $where[] = ['id', '=', $cum->company_id];
        //     $name = DB::table('companies')->where($where)->select('name')->get();
        // }
        if ($cums->isNotEmpty()) {
            $companyIds = $cums->pluck('company_id');
            $name = DB::table('companies')->whereIn('id', $companyIds)->select('name')->get(); // Use whereIn() to query for multiple IDs.
        }
        return view('brand.create', compact('name'));
    }

    public function store(Request $request)
    {
        $createdby = Auth::user()->id;
        $companyName = $request->companyName;
        $company = Company::select('id')->where('name', $companyName)->first();

        $validatedData = $request->validate(Brand::$validatecreate);
        $name = $validatedData['name'];
        $image = $validatedData['logo'];
        $logo = Common::uploadImage($name, $image);
        $validatedData['logo'] = $logo;
        $validatedData['created_by'] = $createdby;
        $validatedData['company_id'] = $company->id;
        $brand = Brand::create($validatedData);
        if ($brand) {
            return redirect()->route('brand.index')->with('success', 'brand created successfully.');
        } else {
            return redirect()->route('brand.index')->with('error', 'Error occur please try after sometime.');
        }
    }

    public function edit($id)
    {
        $data = Brand::find($id);
        $media_base_url = config('constants.media_base_url');

        return view('brand.edit', compact('data', 'media_base_url'));
    }
    public function update(Request $request, $id)
    {
        $brand = Brand::find($id);
        $validatedData = $request->validate(Brand::$validateupdate);

        $name = $validatedData['name'];
        if (!empty($validatedData['logo'])) {
            $image = $validatedData['logo'];
            $logo = Common::uploadImage($name, $image);
            $validatedData['logo'] = $logo;
        }
        $brand->update($validatedData);
        return redirect()->route('brand.index')->with('success', 'Brand updated successfully');
    }

    public function show($id)
    {
        $data = Brand::find($id);
        $media_base_url = config('constants.media_base_url');
        return view('brand.show', compact('data', 'media_base_url'));
    }
    public function destroy($id)
    {
        $brand = Brand::find($id);
        $brand->delete();

        return redirect()->route('brand.index')->withSuccess(__('brand deleted successfully.'));
    }
}
