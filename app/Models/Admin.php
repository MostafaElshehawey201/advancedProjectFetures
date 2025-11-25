<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [
        "status" , 'user_id' , 'created_by' , 'job_title'
    ];


    public function User(){
        return $this->belongsTo(User::class , 'user_id' , 'id');
    }
}
