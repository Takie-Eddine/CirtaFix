<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Symfony\Component\Intl\Countries;
use Illuminate\Validation\Rules;

class ClientController extends Controller
{
    public function index(){
        $clients = User::with('profile')->paginate(\request()->limit_by ?? 10);
        return view('admin.client.index',compact('clients'));
    }


    public function create(){
        return view('admin.client.create',[
            'countries' => Countries::getNames(),
        ]);
    }

    public function store(Request $request){
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required','string','email','max:255','unique:' . User::class],
            'password' => ['required','confirmed',Rules\Password::defaults()],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required','regex:/^[0-9+\-\s()]+$/','min:8','max:20'],
            'birthday' => ['required','date','before:today'],
            'country' => ['required','string','size:2'],
            'city' => ['required','string'],
            'addres' => ['required','string','min:10','max:255'],
            'pincode' => ['nullable','integer']
        ]);

        try {
                DB::beginTransaction();
                    $user = User::create([
                        'name' => $request->username,
                        'email' => $request->email,
                        'password' => Hash::make($request->password),
                    ]);
                    $user->profile()->create([
                        'first_name' => $request->first_name ,
                        'last_name' => $request->last_name ,
                        'phone' => $request->phone ,
                        'birthday' => $request->birthday ,
                        'country' => $request->country ,
                        'city' => $request->city ,
                        'street_address' => $request->addres ,
                        'pincode' => $request->pincode ,
                    ]);
                    event(new Registered($user));
                    DB::commit();
                toastr()->success('Created successfully!', 'Congrats', ['timeOut' => 5000]);
                return redirect()->back();

            } catch (Exception $ex) {
                DB::rollback();
                return $ex;
            }
    }

    public function edit($id){
        $client = User::findOrFail($id);
        $countries = Countries::getNames();
        return view('admin.client.edit',compact('client','countries'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required','string','email','max:255', Rule::unique('users','email')->ignore($id)],
            'password' => ['nullable','confirmed',Rules\Password::defaults()],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required','regex:/^[0-9+\-\s()]+$/','min:8','max:20'],
            'birthday' => ['required','date','before:today'],
            'country' => ['required','string','size:2'],
            'city' => ['required','string'],
            'addres' => ['required','string','min:10','max:255'],
            'pincode' => ['nullable','integer'],
            ]);
            $user = User::findOrFail($id);
            try {
                if ($request->password) {
                    $user->update([
                        'password' => Hash::make($request->password),
                    ]);
                }

                $user->update([
                    'name' => $request->username,
                    'email' => $request->email,
                ]);

                $user->profile()->update([
                        'first_name' => $request->first_name ,
                        'last_name' => $request->last_name ,
                        'phone' => $request->phone ,
                        'birthday' => $request->birthday ,
                        'country' => $request->country ,
                        'city' => $request->city ,
                        'street_address' => $request->addres ,
                        'pincode' => $request->pincode ,
                    ]);
                    DB::commit();
                toastr()->success('Updated successfully!', 'Congrats', ['timeOut' => 5000]);
                return redirect()->back();
            } catch (Exception $ex) {
                DB::rollback();
                return $ex;
            }
    }


    public function delete($id){
        $user = User::findOrFail($id);
        $user->profile()->delete();
        $user->delete();
        toastr()->success('Deleted successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->back();
    }

    public function view($id){

    $client = User::findOrFail($id);
    return view('admin.client.view',compact('client'));
    }
}
