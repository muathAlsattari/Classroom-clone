<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'gender', 'birthday', 'local'];

    protected $casts=[
        'birthday'=>'datetime'
    ];


    public function user()
    {
        return $this->hasOne(User::class,'user_id','id')->withDefault();
    }
}
