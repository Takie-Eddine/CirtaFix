<?php

namespace App\Models\Artisan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ArtisanProfile extends Model
{
    use HasFactory;

    protected $primaryKey = 'artisan_id';


    protected $fillable = [
        'artisan_id' , 'first_name' , 'last_name' , 'birthday' , 'gender' , 'street_address' ,
        'photo' , 'city' , 'country' , 'phone', 'pincode', 'address_work', 'trade_license', 'latitude' , 'longitude'
    ];

    public function user(){
        return $this->belongsTo(Artisan::class,'artisan_id' , 'id');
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
