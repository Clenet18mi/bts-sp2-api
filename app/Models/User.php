<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    // The attributes that are mass assignable.
    protected $fillable = [
        'username',
        'email',
        'password',
        'last_name',
        'first_name',
        'phone',
        'address',
        'birth_date',
        'registration_date',
        'last_login',
        'status',
        'profile_image',
        'is_active',
        'activation_token',
        'email_verified_at',
        'remember_token',
    ];

    // The attributes that should be hidden for arrays.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // The attributes that should be cast to native types.
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'registration_date' => 'datetime',
        'last_login' => 'datetime',
    ];

    // If you need any custom attributes or methods, you can add them here.

    // Example: Mutator for password attribute to hash it before saving
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}
