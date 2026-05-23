<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Admin;
use App\Models\Admin\Role;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index(){

        $admins = Admin::latest()->where('id', '<>', auth()->id())->paginate();
        return view('admin.user.index',compact('admins'));
    }


    public function create(){

        $roles = Role::get();
        return view('admin.user.create',compact('roles'));
    }


    public function store(Request $request) {

        $request->validate([

            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.Admin::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => 'required|numeric|exists:roles,id',
        ]);

        $user = new Admin();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);   // the best place on model
        $user->role_id = $request->role_id;
        // $user->company_id = auth('admin')->user()->company_id;

       // save the new user data
        if($user->save()){
            event(new Registered($user));
            toastr()->success('Created successfully!', 'Congrats', ['timeOut' => 5000]);
            return redirect()->route('admin.user');
        }
        else
            toastr()->error('there is a problem', 'Oops', ['timeOut' => 5000]);
            return redirect()->route('admin.user');

    }



    public function edit($id){

        $admin = Admin::findOrFail($id);
        $roles = Role::get();

        return view('admin.user.edit',compact('admin','roles'));
    }



    public function update(Request $request,$id){
        //return $request ;
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role_id' => ['required',Rule::exists('roles','id')],
            'email' => ['required','email',Rule::unique('admins','email')->ignore($id)],
            'password'  => 'required_without:id|confirmed',
        ]);
        $admin = Admin::findOrFail($id);

        if ($request->password) {
            $admin->update([
                'name'=> $request->name,
                'role_id' => $request->role_id,
                'email' => $request->email,
                'password'  => Hash::make($request->password),
            ]);
        }

        $admin->update([
            'name'=> $request->name,
            'role_id' => $request->role_id,
            'email' => $request->email,
        ]);
        toastr()->success('Updated successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->route('admin.user');

    }

    public function view($id){

        $admin = Admin::with('role')->findOrFail($id);
        //$roles = Role::get();

        return view('admin.user.view',compact('admin'));

    }


    public function delete($id){

        $admin = Admin::findOrFail($id);
        $admin -> delete();
        toastr()->success('Deleted successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->route('admin.user');

    }
}
