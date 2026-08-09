<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;
use App\Models\Reservation;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ================= ROLE =================

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // ================= RESERVATION =================

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // ================= CHECK PERMISSION =================

public function hasPermission($permission)
{
    // ================= ROLE TIDAK ADA =================

    if (!$this->role)
    {
        return false;
    }

    // // ================= ADMIN FULL ACCESS =================

    // if ($this->role->name == 'admin')
    // {
    //     return true;
    // }

    // ================= CEK PERMISSION =================

    return $this->role
        ->permissions
        ->contains(
            'name',
            $permission
        );
}

public function hasAnyPermission(array $permissions): bool
{
    foreach ($permissions as $permission) {
        if ($this->hasPermission($permission)) {
            return true;
        }
    }

    return false;
}

}