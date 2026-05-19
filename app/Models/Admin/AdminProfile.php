<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdminProfile extends Model
{
    use HasFactory;


    protected $primaryKey = 'admin_id';


    protected $fillable = [
        'admin_id' , 'first_name' , 'last_name' , 'birthday' , 'gender' , 'street_address' ,
        'photo' , 'city' , 'country' , 'locale' , 'phone',
    ];



    public function user(){
        return $this->belongsTo(Admin::class,'admin_id' , 'id');
    }


    public function getImageUrlAttribute(){

        if(!$this->photo){
            return asset('app-assets/images/portrait/small/avatar-s-11.jpg');
        }

        if (Str::startsWith($this->photo,['http://' , 'https://'])) {
            return $this->photo;
        }

        return asset('storage/'.$this->photo);

    }
}
