<?php

namespace App\Models\Artisan;

use App\Models\Admin\Artisanat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Artisan extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $fillable = [
        'name',
        'email',
        'password',
        'artisanat_id',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];



    public function profile(){
        return $this->hasOne(ArtisanProfile::class,'artisan_id' , 'id')
        ->withDefault();
    }

    public function artisanat(){
        return $this->belongsTo(Artisanat::class,'artisanat_id','id')
        ->withDefault();
    }
}
