<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'registration_date' => 'datetime',
        'last_login' => 'datetime',
    ];

    public function loans() : belongsToMany
    {
        return $this->belongsToMany('App\Models\Loan');
    }
}
