<?php

namespace App\Models\Auth;

use Illuminate\Foundation\Auth\User as Authenticatable; // Change this
use Tymon\JWTAuth\Contracts\JWTSubject; // Add this

class User extends Authenticatable implements JWTSubject
{
    protected $table = 'users';

    protected $fillable = [
        'google_id',
        'name',
        'picture',
        'status'
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'name' => $this->name,
            'picture' => $this->picture
        ];
    }
}
