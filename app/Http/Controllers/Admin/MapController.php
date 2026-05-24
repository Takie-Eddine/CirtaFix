<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artisan\Artisan;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(){

        $artisans = Artisan::with(['profile', 'artisanat'])->get();
        return view('admin.map',compact('artisans'));
    }
}
