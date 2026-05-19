<?php

namespace App\Models;

use App\Models\Roles;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Users extends Authenticatable implements JWTSubject
{
    use HasFactory,HasUuids;
    protected $table = 'users';
    protected $primaryKey = 'id';
    public $incrementing = false;
    public $keyType = 'string';
    protected $fillable = ['name','email','password','id_role'];
    protected $hidden = ['password','created_at','updated_at'];


    
    public function role()
    {
        return $this->belongsTo(Roles::class, 'id_role', 'id');
    }
    public function presensi()
    {
        return $this->hasMany(Presensi::class,'user_id');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
                'id' => $this->id,
                'role' => optional($this->role)->name,
            ];
    }
}
