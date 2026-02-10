<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stream extends Model
{
    use HasFactory,HasUuids ;

   
   
    
    protected $fillable=['id','classroom_id','classwork_id','user_id','content','link'];
   
    
    public function getUpdatedAtColumn()
    {
        
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
