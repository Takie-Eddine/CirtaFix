<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Languages;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Facades\Image as Image;


class ProfileController extends Controller
{
    public function index(){
        $admin = Auth::user('admin');

        return view('admin.profile.index',[
            'admin'=> $admin,
            'countries' => Countries::getNames(),
            ]);
    }



    public function update($id, Request $request){
        $request->validate([
            'first_name' => ['required' ,'string' , 'max:255'],
            'last_name' => ['required' ,'string' , 'max:255'],
            'birthday' => ['required' ,'date' , 'before:today'],
            'gender' => ['in:male,female'],
            'country' => ['required' ,'string' , 'size:2'],
            'city' => ['required' ,'string'],
            'street_address' => ['required', 'string', 'min:10', 'max:255'],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png'],
        ]);
        $admin = Auth::user('admin');
        $user =  Admin::findOrFail($id);

        if ($admin != $user) {
            toastr()->error('An error has occurred please try again later.');
            return redirect()->back();
        }
        $old_photo = $admin->profile->photo;

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = $file->store('profile',[
                'disk' => 'public',
            ]);

            $data['photo']= $path;
        };

        //dd($data);
        $admin->profile->fill($data)-> save();

        if ($old_photo && isset($data['photo'])) {
            Storage::disk('public')->delete($old_photo);
        }


        toastr()->success('Updated successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->route('admin.profile');
    }


    public function security (){

        $admin = Auth::user('admin');

        return view('admin.profile.security',[
            'admin' => $admin,
        ]);

    }


    public function security_update(Request $request){

        $admin = $request->user('admin');

        $request->validate([
            'username' => ['required','string',Rule::unique('admins','name')->ignore($admin->id),'max:255'],
            'email' => ['required','string','email',Rule::unique('admins','email')->ignore($admin->id)],
            'password' => ['nullable','confirmed',],
        ]);



        if ($request->password) {
            $admin->update([
                'name' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password) ,
            ]);
        }else{
            $admin->update([
                'name' => $request->username,
                'email' => $request->email,
            ]);
        }

        toastr()->success('Updated successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->route('admin.profile.security');

    }

}
