<?php

namespace App\Models\Admin;

use App\Notifications\AdminResetPasswordNotification;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class Admin extends Authenticatable implements CanResetPasswordContract
{
    use HasApiTokens, HasFactory, Notifiable, CanResetPassword;

    protected $guard = 'admin';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id'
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
        return $this->hasOne(AdminProfile::class,'admin_id' , 'id')
        ->withDefault();
    }


    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }


    public function sendPasswordResetNotification($token){
    $this->notify(new AdminResetPasswordNotification($token));
    }
}
