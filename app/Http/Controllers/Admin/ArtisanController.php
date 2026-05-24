<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Artisanat;
use App\Models\Artisan\Artisan;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Symfony\Component\Intl\Countries;
use Illuminate\Support\Facades\Http;

class ArtisanController extends Controller
{
    public function index(){
        $artisans = Artisan::with('profile')->paginate(\request()->limit_by ?? 10);
        return view('admin.artisan.index',compact('artisans'));
    }


    public function create(){
        $artisanats = Artisanat::all();
        return view('admin.artisan.create',[
            'countries' => Countries::getNames(),
            'artisanats' => $artisanats,
        ]);
    }


    public function store(Request $request){
        $request->validate([

            'username' => ['required', 'string', 'max:255'],
            'email' => ['required','string','email','max:255','unique:' . Artisan::class],
            'password' => ['required','confirmed',Rules\Password::defaults()],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required','regex:/^[0-9+\-\s()]+$/','min:8','max:20'],
            'birthday' => ['required','date','before:today'],
            'country' => ['required','string','size:2'],
            'city' => ['required','string'],
            'addres' => ['required','string','min:10','max:255'],
            'pincode' => ['nullable','integer'],
            'artisanat' => ['required',Rule::exists('artisanats', 'id')],
            'address_work' => ['required','string','min:10','max:255'],
            'trade_license' => ['required','regex:/^\d{2}-\d{2}-\d{5}$/'],
            ], [
            'trade_license.regex' =>
                'Trade license format must be like 25-01-00057.',
            ]);
            try {
                DB::beginTransaction();
                    $user = Artisan::create([
                        'name' => $request->username,
                        'email' => $request->email,
                        'password' => Hash::make($request->password),
                        'artisanat_id'=> $request->artisanat,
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
                        'address_work' => $request->address_work ,
                        'trade_license' => $request->trade_license ,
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
        $artisan = Artisan::findOrFail($id);
        $artisanats = Artisanat::all();
        $countries = Countries::getNames();
        return view('admin.artisan.edit',compact('artisan','countries','artisanats'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required','string','email','max:255', Rule::unique('artisans','email')->ignore($id)],
            'password' => ['nullable','confirmed',Rules\Password::defaults()],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required','regex:/^[0-9+\-\s()]+$/','min:8','max:20'],
            'birthday' => ['required','date','before:today'],
            'country' => ['required','string','size:2'],
            'city' => ['required','string'],
            'addres' => ['required','string','min:10','max:255'],
            'pincode' => ['nullable','integer'],
            'artisanat' => ['required',Rule::exists('artisanats', 'id')],
            'address_work' => ['required','string','min:10','max:255'],
            'trade_license' => ['required','regex:/^\d{2}-\d{2}-\d{5}$/'],
            ], [
            'trade_license.regex' =>
                'Trade license format must be like 25-01-00057.',
            ]);
            $artisan = Artisan::findOrFail($id);
            // try {
                if ($request->password) {
                    $artisan->update([
                        'password' => Hash::make($request->password),
                    ]);
                }

                $artisan->update([
                    'name' => $request->username,
                    'email' => $request->email,
                    'artisanat_id'=> $request->artisanat,
                ]);

                $artisan->profile()->update([
                        'first_name' => $request->first_name ,
                        'last_name' => $request->last_name ,
                        'phone' => $request->phone ,
                        'birthday' => $request->birthday ,
                        'country' => $request->country ,
                        'city' => $request->city ,
                        'street_address' => $request->addres ,
                        'pincode' => $request->pincode ,
                        'address_work' => $request->address_work ,
                        'trade_license' => $request->trade_license ,
                    ]);
                    DB::commit();
                toastr()->success('Updated successfully!', 'Congrats', ['timeOut' => 5000]);
                return redirect()->back();
            // } catch (Exception $ex) {
            //     DB::rollback();
            //     return $ex;
            // }
    }


    public function delete($id){
        $artisan = Artisan::findOrFail($id);
        $artisan->profile()->delete();
        $artisan->delete();
        toastr()->success('Deleted successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->back();
    }


    public function view($id){

    $client = Artisan::findOrFail($id);
    return view('admin.artisan.view',compact('client'));
    }

}
