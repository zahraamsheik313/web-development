<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;

class users extends Model implements JWTSubject
{
    // Table name
    protected $table = 'users';

    // Primary key
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Enable timestamps (created_at, updated_at)
    public $timestamps = true;

    // Fillable fields
    protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'phoneNb',
        'password',
        'role_id',
    ];
      public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
      public function role()
    {
        return $this->belongsTo(Role::class);
    }
}