<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Classwork extends Model
{
    use HasFactory;

    const TYPE_ASSIGNEMNT='assignment';
    const TYPE_MATERIAL='material';
    const TYPE_QUSETION='question';
    const TYPE_PUBLISHED='published';
    const TYPE_DRAFT='draft';

    protected $fillable=['classroom_id','user_id','topic_id','title','description','type','status','published_at','options']; 

   protected $casts=[
    'options'=>'json',
    'published_at'=>'datetime'
   ];

   public function scopeSearch(Builder $builder,$request){
    if($request->search){
        $builder->where('title','LIKE',"%{$request->search}%")
        ->orWhere('description','LIKE',"%{$request->search}%"); }
   }

    public function classroom():BelongsTo
    {
        return $this->belongsTo(Classroom::class,'classroom_id','id');
    }

    public function topic():BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
        ->withPivot(['grade','submitted_at','status','created_at'])
        ->using(ClassworkUser::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class,'commentable')->latest();
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}


