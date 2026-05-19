<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Artisanat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ArtisanatController extends Controller
{
    public function index(){

        $artisanats = Artisanat::paginate(\request()->limit_by ?? 10);

        return view('admin.artisanat.index',compact('artisanats'));
    }


    public function create(){
        return view('admin.artisanat.create');
    }


    public function store(Request $request){


    $request->validate([
        'name' => ['required', 'string', 'min:3'],
        'description' => ['nullable', 'string', 'min:10','max:50' ],
    ]);

        Artisanat::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        toastr()->success('Created successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->back();
    }

    public function edit($id){

        $artisanat = Artisanat::findOrFail($id);
        return view('admin.artisanat.edit',compact('artisanat'));
    }


    public function update($id, Request $request){
        $artisanat = Artisanat::findOrFail($id);

        $request->validate([
        'name' => ['required', 'string', 'min:3'],
        'description' => ['nullable', 'string', 'min:10','max:50' ],
    ]);


        $artisanat->update([
            'name' =>  $request->name,
            'description' => $request->description,
        ]);

        toastr()->success('Updated successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->back();
    }



    public function delete($id){
        $artisanat = Artisanat::findOrFail($id);
        $artisanat->delete();
        toastr()->success('Deleted successfully!', 'Congrats', ['timeOut' => 5000]);
        return redirect()->back();
    }


}
