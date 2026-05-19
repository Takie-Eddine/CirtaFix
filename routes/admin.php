<?php

use App\Http\Controllers\Admin\ArtisanatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;





Route::group(['namespace' => 'Admin' ,'middleware' => ['auth:admin', 'verified'] , 'as'=>'admin.' , 'prefix' => 'admin'],function(){

    Route::get('/',[DashboardController::class,'index'])->name('admin');

    Route::group(['prefix'=>'profile'  ],function(){
        Route::get('/', [ProfileController::class, 'index'])->name('profile');
        Route::post('/update/{id}', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/security', [ProfileController::class, 'security'])->name('profile.security');
        Route::patch('/security/update', [ProfileController::class, 'security_update'])->name('profile.security.update');
    });

    Route::group(['prefix'=>'artisanat'  ],function(){
        Route::get('/', [ArtisanatController::class, 'index'])->name('artisanat');
        Route::get('/create', [ArtisanatController::class, 'create'])->name('artisanat.create');
        Route::post('/store', [ArtisanatController::class, 'store'])->name('artisanat.store');
        Route::get('/edit/{id}', [ArtisanatController::class, 'edit'])->name('artisanat.edit');
        Route::post('/update/{id}', [ArtisanatController::class, 'update'])->name('artisanat.update');
        Route::delete('/delete/{id}', [ArtisanatController::class, 'delete'])->name('artisanat.delete');
    });

});
require __DIR__.'/authadmin.php';
