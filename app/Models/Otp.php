<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $fillable = [
        "otp" , 'user_id' , 'expires_at' , 'used'
    ];


    protected $dates=[
        "expires_at"
    ];

    protected $hidden = [
        'otp'
    ];

    public function User(){
        return $this->belongsTo(User::class , 'user_id' , 'id');
    }
}
