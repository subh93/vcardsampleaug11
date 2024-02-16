<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Models\Card;
use App\Models\ProfileGroup;
use CURLFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UploadCardController extends Controller
{

    public function index(Request $request, $id)
    {
        $id = $request->id;
        $user = Auth::user();
        // $profiles = ProfileGroup::select('id', 'profile_name')->where('user_id', $user->id)->get();
        if (!empty($request->id)) {
            $profiles = ProfileGroup::select('id', 'profile_name')->where('id', $request->id)->where('user_id', $user->id)->first();
            $group = $profiles->id;
            $group_name = $profiles->name;
            session(['group_id' => $group, 'group_name' => $profiles]);
        }

        return view('uploadCard.index', compact('profiles', 'id'));
    }

    public function cardEdit(Request $request)
    {
        $request->validate([
            'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $file                  = $request->file('img');
        $extension             = $file->getClientOriginalExtension();
        $newName               =  mt_rand() . '.' . $extension;
        $path = $file->storeAs('public/media', $newName);
        $imageSrc = url(Storage::url($path));
        $val = $newName;

        $group_id = $request->profile;
        $value = $request->img;
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://merchants.loqalbot.com/extract_data',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array('image' => new CURLFile($value)),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $data = json_decode($response, true);
        if (!empty($data['business_name'])) {
            $companyName = $data['business_name'];
        }
        if (!empty($data['company_url'])) {
            $companyUrl = $data['company_url'];
        }
        $address = $email = $name = $phone = $companyName = $companyUrl = "";
        if (!empty($data['company_addresses'])) {
            $company_address = $data['company_addresses'];
            $address = implode(', ', $company_address);
        }
        if (!empty($data['person_names'])) {
            $person_Name = $data['person_names'];
            $name = implode(', ', $person_Name);
        }
        if (!empty($data['phone_numbers'])) {
            $phoneNumber = $data['phone_numbers'];
            $phone = implode(', ', $phoneNumber);
        }
        if (!empty($data['email_addresses'])) {
            $email_address = $data['email_addresses'];
            $email = implode(',', $email_address);
        }
        session([
            'companyName' => $companyName,
            'companyUrl' => $companyUrl,
            'address' => $address,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'group_id' => $group_id,
            'img' => $imageSrc,
            'val' => $val
        ]);

        return redirect()->route('view-card');
    }

    public function viewCard()
    {

        return view('uploadCard.showCard');
    }

    public function storeCard(Request $request)
    {
        $group_id = $request->group_id;
        $user = Auth::user()->id;

        $validate = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'company_name' => 'required|string|min:5|max:255',
            'company_url' => 'nullable|url',
            'email' => [
                'required',
                Rule::unique('cards')->where(function ($query) use ($user) {
                    return $query->where('user_id', $user);
                }),
            ],
            'phone' => [
                'required',
                Rule::unique('cards')->where(function ($query) use ($user) {
                    return $query->where('user_id', $user);
                }),
            ],
            'address' => 'nullable|string',
            'group_id' => 'int',
            'card' => 'nullable',
        ]);
        $filePath = storage_path('app/public/media/' . $request->card);

        $s3Path = 'locomedia/' . basename($filePath);
        $image = str_replace('locomedia/', '', $s3Path);
        $s3 = Storage::disk('s3')->put($s3Path, file_get_contents($filePath));

        $validate['card'] = $image;
        $validate['user_id'] = $user;
        $card = Card::create($validate);
        $createdId = $card->id;

        session()->forget([
            'companyName',
            'companyUrl',
            'address',
            'name',
            'phone',
            'email',
            'group_id',
            'img',
            'val',
        ]);
        if (Storage::exists('public/media/' . $request->card)) {
            Storage::delete('public/media/' . $request->card);
        }


        return redirect(route('meeting-notes', compact('group_id', 'createdId')))->with('success', 'Saved successfully');
    }

    public function note(Request $request)
    {

        $group_id = $request['group_id'];
        $createdId = $request['createdId'];
        return view('uploadCard.note', compact('group_id', 'createdId'));
    }
    public function saveNote(Request $request)
    {
        $createdId = $request->createdId;
        $group = $request->group_id;
        $user = Auth::user()->id;
        $validate = $request->validate([
            'meeting_note' => 'nullable'
        ]);
        $notes = Card::select('id')->where('id', $createdId)->first();
        if ($notes) {
            $notes->update($validate);
        }
        return redirect(route('time', compact('group', 'createdId')));
    }
    public function time(Request $request)
    {
        $group = $request['group'];
        $createdId = $request['createdId'];
        return view('uploadCard.time', compact('group', 'createdId'));
    }

    public function saveTime(Request $request)
    {
        $user = Auth::user()->id;
        $group_id = $request->group_id;
        $createdId = $request->createdId;
        $validate = $request->validate([
            'meeting_type' => 'nullable|string',
            'meeting_name' => 'nullable|string',
            'meeting_datetime' => 'nullable',
            'meeting_venue' => 'nullable|string|min:3',
            'meeting_url' => 'nullable|url'
        ]);
        $time = Card::select('id')->where('id', $createdId)->first();
        if ($time) {
            $time->update($validate);
        }
        return redirect(route('card-list', ['id' => $group_id]));
    }
    public function cardData(Request $request)
    {
        $user = Auth::user()->id;
        if (auth()->user()->hasRole('Client')) {
            if (!empty($request->id)) {
                $group_id = $request->id;
                $cards = Card::where('user_id', $user)->where('group_id', $group_id)->get();
                $profileName = ProfileGroup::select('profile_name')->where('id',$group_id)->first();
                if (!empty($cards) && count($cards) > 0) {
                    $media_base_url = config('constants.media_base_url');
                    return view('uploadCard.cardlist', compact('cards', 'group_id', 'media_base_url','profileName'));
                }

                return redirect(route('upload-card', ['id' => $group_id]));
            } else {
                $cards = Card::where('user_id', $user)->get();
                $media_base_url = config('constants.media_base_url');
                return view('uploadCard.cardlist', compact('cards', 'media_base_url'));
            }
        } elseif (auth()->user()->hasRole('Super Admin')) {
            $cards = Card::get();
            $media_base_url = config('constants.media_base_url');
            return view('uploadCard.cardlist', compact('cards', 'media_base_url'));
        }
    }
    public function cardShow(Request $request, $id)
    {
        $card = Card::find($id);
        $media_base_url = config('constants.media_base_url');

        return view('uploadCard.show', compact('card', 'media_base_url'));
    }

    public function edit(Request $request, $id)
    {
        $card = Card::find($id);
        $media_base_url = config('constants.media_base_url');

        return view('uploadCard.cardEdit', compact('card', 'media_base_url'));
    }

    public function updateCard(Request $request, $id)
    {
        $user = Auth::user()->id;
        $card = Card::find($id);
        $groupId = $card->group_id;
        $validatedData = $request->validate([
            'name'  => 'required|string|min:3|max:255',
            'company_name'  => 'required|string|min:5|max:255',
            'company_url' => 'nullable|url',
            'email' => [
                'required',
                Rule::unique('cards')->where(function ($query) use ($user) {
                    return $query->where('user_id', $user);
                })->ignore($card->id),
            ],
            'phone' => [
                'required',
                Rule::unique('cards')->where(function ($query) use ($user) {
                    return $query->where('user_id', $user);
                })->ignore($card->id),
            ],
            'meeting_note'     => 'nullable',
            'meeting_type' => 'nullable|string',
            'meeting_datetime' => 'nullable',
            'meeting_name'  => 'nullable|string',
            'address'  => 'nullable',
            'card'   => 'nullable',
            'meeting_venue' => 'nullable|string|min:3',
            'meeting_url' => 'nullable|url'
        ]);

        $card->update($validatedData);
        $media_base_url = config('constants.media_base_url');

        return redirect()->route('card-list', ['id' => $groupId])
            ->with('success', 'Card updated successfully');
    }
    public function deleteCard($id)
    {
        $card = Card::find($id);
        $card->delete();
        return redirect()->route('profile-group.index')
            ->withSuccess(__('Card deleted successfully.'));
    }
}
