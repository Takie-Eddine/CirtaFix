<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UserProfile extends Model
{
    use HasFactory;

    protected $primaryKey = 'user_id';


    protected $fillable = [
        'user_id' , 'first_name' , 'last_name' , 'birthday' , 'gender' , 'street_address' ,
        'photo' , 'city' , 'country' , 'locale' , 'phone',
    ];



    public function user(){
        return $this->belongsTo(User::class,'user_id' , 'id');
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
