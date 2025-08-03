<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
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
        'reoleId',
    ];
}