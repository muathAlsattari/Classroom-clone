<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Classroom extends Model
{
    use HasFactory, SoftDeletes;

    public static string $disk = 'public';

    protected $fillable = ['name', 'user_id', 'section', 'subject', 'room', 'theme', 'cover_image_path', 'code'];

    protected static function booted()
    {
        // static::addGlobalScope('user', function (Builder $query) {
        //     if ($id = Auth::id()) {
        //         $query->where('classrooms.user_id', $id)
        //             ->orWhereExists(function (QueryBuilder $query) use ($id) {
        //                 $query->select(DB::raw('1'))
        //                     ->from('classroom_user')
        //                     ->whereColumn('classroom_id', '=', 'classrooms.id')
        //                     ->where('user_id', '=', $id);
        //             });
        //     }
        // });
    }

    public function classworks(): HasMany
    {
        return $this->hasMany(Classwork::class, 'classroom_id', 'id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class, 'classroom_id', 'id');
    }

    public function streams(): HasMany
    {
        return $this->hasMany(Stream::class)->latest();
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'classroom_user',
            'classroom_id',
            'user_id',
            'id',
            'id'
        )
            ->withPivot(['role', 'created_at', 'user_id']);
    }

    public function teachers()
    {
        return $this->users()->wherePivot('role', '=', 'teacher');
    }
    public function students()
    {
        return $this->users()->wherePivot('role', '=', 'student');
    }


    public function getRouteKeyName()
    {
        return 'id';
    }

    public function scopeActive(Builder $query, $status = 'active')
    {
        $query->where('status', $status);
    }

    public function join($user_id, $role = 'student')
    {
        $exists = $this->users()->where('id','=',$user_id)->exists();

        if ($exists) {
                throw new Exception('User already joined the classroom');
            }

        $this->users()->attach($user_id, [
            'role'         => $role,
            'created_at'   => now(),
        ]);
        // DB::table('classroom_user')->insert([
        //     'classroom_id' => $this->id,
        //     'user_id'      => $user_id,
        //     'role'         => $role,
        //     'created_at'   => now(),
        // ]);

    }

    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image_path) {
            return  Storage::disk('public')->url($this->cover_image_path);//asset('storage/' . $this->cover_image_path);
        }
        return null;
    }
}