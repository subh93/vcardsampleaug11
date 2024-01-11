<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Brand;
use App\Models\Client;
use App\Models\Company;
use App\Models\CompanyAssignUser;
use App\Models\Document;
use App\Models\Menu;
use App\Models\ProfileGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{

    public function index(Request $request)
    {
        $key = ['id', 'name', 'document'];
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
        if (!in_array('document',$menu)) {
            return redirect()->route('profile.index');
        }
        $documents = Document::select($key)->where('user_id', $user->id)->where('profile_group_id', $group_id->id)->where('temp_id', $group_id->temp_id)->get();
        $media_base_url = config('constants.media_base_url');

        return view('profile.document', compact('documents', 'user', 'media_base_url'));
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
            'name' => 'string|max:100|regex:/^[A-Za-z\s_-]+$/',
            'document' => $imgvalidate
        ]);

        if (!empty($request->hidden)) {
            $data = [];
            if (!empty($validate['document'])) {
                $name = $validate['name'];
                $doc = $validate['document'];
                $document_name = Common::uploadDocument($name, $doc);
                $data['document'] = $document_name;
            }
            $data['name'] = $validate['name'];
            $document = Document::where('id', $request->hidden)->update($data);
        } else {
            $name = $validate['name'];
            $doc = $validate['document'];
            $document_name = Common::uploadDocument($name, $doc);

            $document = Document::create([
                'document' => $document_name,
                'company_id' => $company->company_id,
                'user_id' => $user,
                'name' =>  $validate['name'],
                'profile_group_id' => $group_id->id,
                'visibility' => $visibility,
                'temp_id' => $group_id->temp_id,
            ]);
        }
        if ($document) {
            return redirect()->back()->with('success', 'Document updated successfully');
        }
    }
    public function destroy($id)
    {
        $doc = Document::find($id);
        $doc->delete();

        if ($doc) {
            return redirect()->back()->with('success', 'Document deleted successfully');
        }
    }

    public function storeSetting(Request $request)
    {
        if (!empty($request->value)) {
            Document::where('id', $request->id)->update(['visibility' => $request->value]);
        }
    }
}
