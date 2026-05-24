<?php

use App\Http\Controllers\Admin\ArtisanatController;
use App\Http\Controllers\Admin\ArtisanController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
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
    Route::group(['prefix'=>'user'  ],function(){
        Route::get('/', [UserController::class, 'index'])->name('user');
                Route::get('/create', [UserController::class, 'create'])->name('user.create');
                Route::post('/store', [UserController::class, 'store'])->name('user.store');
                Route::get('/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
                Route::post('/update/{id}', [UserController::class, 'update'])->name('user.update');
                Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
                // Route::get('/view/{id}', [UserController::class, 'view'])->name('user.view');
                // Route::post('/status/{id}', [UserController::class, 'status'])->name('users.status');
    });


    Route::group(['prefix' =>'role'], function () {
        Route::get('/', [RoleController::class, 'rolepermission'])->name('role');
        Route::get('/create', [RoleController::class, 'create'])->name('role.create');
        Route::post('/store', [RoleController::class, 'store'])->name('role.store');
        Route::get('/edit/{id}', [RoleController::class, 'edit'])->name('role.edit');
        Route::post('/update/{id}', [RoleController::class, 'update'])->name('role.update');
        Route::delete('/delete/{id}', [RoleController::class, 'delete'])->name('role.delete');
        // Route::get('/view/{id}', [RoleController::class, 'view'])->name('roles.view');

    });
    Route::group(['prefix' =>'artisan'], function () {
        Route::get('/', [ArtisanController::class, 'index'])->name('artisan');
        Route::get('/create', [ArtisanController::class, 'create'])->name('artisan.create');
        Route::post('/store', [ArtisanController::class, 'store'])->name('artisan.store');
        Route::get('/edit/{id}', [ArtisanController::class, 'edit'])->name('artisan.edit');
        Route::post('/update/{id}', [ArtisanController::class, 'update'])->name('artisan.update');
        Route::delete('/delete/{id}', [ArtisanController::class, 'delete'])->name('artisan.delete');
        Route::get('/view/{id}', [ArtisanController::class, 'view'])->name('artisan.view');

    });

    Route::group(['prefix' =>'client'], function () {
        Route::get('/', [ClientController::class, 'index'])->name('client');
        Route::get('/create', [ClientController::class, 'create'])->name('client.create');
        Route::post('/store', [ClientController::class, 'store'])->name('client.store');
        Route::get('/edit/{id}', [ClientController::class, 'edit'])->name('client.edit');
        Route::post('/update/{id}', [ClientController::class, 'update'])->name('client.update');
        Route::delete('/delete/{id}', [ClientController::class, 'delete'])->name('client.delete');
        Route::get('/view/{id}', [ClientController::class, 'view'])->name('client.view');

    });

    Route::get('/map', [MapController::class, 'index'])->name('map');
});
require __DIR__.'/authadmin.php';
