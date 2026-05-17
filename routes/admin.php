<?php

use App\Http\Controllers\Admin\Admin;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;





Route::group(['namespace' => 'Admin' ,'middleware' => ['auth:admin', 'verified'] , 'as'=>'admin.' , 'prefix' => 'admin'],function(){

    Route::get('/',[DashboardController::class,'index'])->name('admin');


});
require __DIR__.'/authadmin.php';
